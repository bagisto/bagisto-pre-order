<?php

namespace Webkul\PreOrder\Type;

use Illuminate\Http\UploadedFile;
use Webkul\Checkout\Contracts\CartItem;
use Webkul\PreOrder\Helpers\Product as PreOrderProduct;
use Webkul\Product\Exceptions\InsufficientProductInventoryException;
use Webkul\Product\Type\Simple as BaseSimpleType;

class Simple extends BaseSimpleType
{
    /**
     * Add product. Returns error message if can't prepare product.
     *
     * @param  array  $data
     * @return array
     *
     * @throws InsufficientProductInventoryException
     */
    public function prepareForCart($data)
    {
        if (
            $this->product->customizable_options->where('is_required', 1)->isNotEmpty()
            && empty($data['customizable_options'])
        ) {
            return trans('product::app.checkout.cart.missing-options');
        }

        $data['quantity'] = $this->handleQuantity((int) ($data['quantity'] ?? 1));

        $data = $this->getQtyRequest($data);

        if (! app(PreOrderProduct::class)->isPreOrderable($this->product)) {
            if (! $this->haveSufficientQuantity($data['quantity'])) {
                throw new InsufficientProductInventoryException(trans('product::app.checkout.cart.inventory-warning'));
            }
        }

        $price = $this->getFinalPrice();

        if (! empty($data['customizable_options'])) {
            $formattedCustomizableOptions = $this->formatRequestedCustomizableOptions($data['customizable_options']);

            foreach ($formattedCustomizableOptions->where('type', 'file') as $option) {
                if (
                    isset($option['prices'][0]['label'])
                    && $option['prices'][0]['label'] instanceof UploadedFile
                    && ! $this->isCustomizableFileAllowed($option['prices'][0]['label'], $option['supported_file_extensions'])
                ) {
                    return trans('product::app.checkout.cart.invalid-file-extension');
                }
            }

            $formattedCustomizableOptions = $formattedCustomizableOptions->map(function ($option) use ($data) {
                if ($option['type'] === 'file') {
                    $file = $option['prices'][0]['label'];

                    if (
                        ! empty($file)
                        && $file instanceof UploadedFile
                    ) {
                        $option['prices'][0]['label'] = $this->storeCustomizableFile($file, $data['cart_id']);
                    } else {
                        $filePath = collect($data['formatted_customizable_options'] ?? [])
                            ->firstWhere('id', $option['id']);

                        $option['prices'][0]['label'] = $filePath['prices'][0]['label'] ?? '';
                    }
                }

                return $option;
            });

            $price += $formattedCustomizableOptions->sum('total_price');

            $data['formatted_customizable_options'] = $formattedCustomizableOptions->toArray();
        }

        return [
            [
                'product_id' => $this->product->id,
                'sku' => $this->product->sku,
                'quantity' => $data['quantity'],
                'name' => $this->product->name,
                'price' => $convertedPrice = core()->convertPrice($price),
                'price_incl_tax' => $convertedPrice,
                'base_price' => $price,
                'base_price_incl_tax' => $price,
                'total' => $convertedPrice * $data['quantity'],
                'total_incl_tax' => $convertedPrice * $data['quantity'],
                'base_total' => $price * $data['quantity'],
                'base_total_incl_tax' => $price * $data['quantity'],
                'weight' => (float) ($this->product->weight ?? 0),
                'total_weight' => (float) ($this->product->weight ?? 0) * $data['quantity'],
                'base_total_weight' => (float) ($this->product->weight ?? 0) * $data['quantity'],
                'type' => $this->product->type,
                'additional' => $this->getAdditionalOptions($data),
            ],
        ];
    }

    /**
     * Check the quantity of a cart item, against the pre-order limit for a pre-orderable one.
     *
     * @param  CartItem  $cartItem
     * @return bool
     */
    public function isItemHaveQuantity($cartItem)
    {
        $preOrderProduct = app(PreOrderProduct::class);

        if ($preOrderProduct->isPreOrderable($cartItem->product)) {
            return $preOrderProduct->isWithinPreOrderQuantity($cartItem->product, (int) $cartItem->quantity);
        }

        return parent::isItemHaveQuantity($cartItem);
    }
}
