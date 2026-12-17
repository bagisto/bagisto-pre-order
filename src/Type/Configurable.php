<?php

namespace Webkul\PreOrder\Type;

use Webkul\Checkout\Contracts\CartItem;
use Webkul\PreOrder\Helpers\Product as PreOrderProduct;
use Webkul\Product\Exceptions\InsufficientProductInventoryException;
use Webkul\Product\Type\Configurable as BaseConfigurable;

class Configurable extends BaseConfigurable
{
    /**
     * Add product. Returns error message if can't prepare product.
     *
     * @param  array  $data
     * @return array|string
     */
    public function prepareForCart($data)
    {
        $data['quantity'] = parent::handleQuantity((int) ($data['quantity'] ?? 1));

        if (empty($data['selected_configurable_option'])) {
            return trans('product::app.checkout.cart.missing-options');
        }

        $data = $this->getQtyRequest($data);

        if (! in_array((int) $data['selected_configurable_option'], $this->getChildrenIds(), true)) {
            return trans('product::app.checkout.cart.missing-options');
        }

        $childProduct = $this->productRepository->find($data['selected_configurable_option']);

        if (! $childProduct) {
            return trans('product::app.checkout.cart.missing-options');
        }

        if (! app(PreOrderProduct::class)->isPreOrderable($this->product, $childProduct)) {
            if (! $childProduct->haveSufficientQuantity($data['quantity'])) {
                throw new InsufficientProductInventoryException(trans('product::app.checkout.cart.inventory-warning'));
            }
        }

        $price = $childProduct->getTypeInstance()->getFinalPrice();

        return [
            [
                'product_id' => $this->product->id,
                'sku' => $this->product->sku,
                'name' => $this->product->name,
                'type' => $this->product->type,
                'quantity' => $data['quantity'],
                'price' => $convertedPrice = core()->convertPrice($price),
                'price_incl_tax' => $convertedPrice,
                'base_price' => $price,
                'base_price_incl_tax' => $price,
                'total' => $convertedPrice * $data['quantity'],
                'total_incl_tax' => $convertedPrice * $data['quantity'],
                'base_total' => $price * $data['quantity'],
                'base_total_incl_tax' => $price * $data['quantity'],
                'weight' => $childProduct->weight,
                'total_weight' => $childProduct->weight * $data['quantity'],
                'base_total_weight' => $childProduct->weight * $data['quantity'],
                'additional' => $this->getAdditionalOptions($data),
            ],
            [
                'parent_id' => $this->product->id,
                'product_id' => (int) $data['selected_configurable_option'],
                'sku' => $childProduct->sku,
                'name' => $childProduct->name,
                'type' => $childProduct->type,
                'additional' => [
                    'product_id' => (int) $data['selected_configurable_option'],
                    'parent_id' => $this->product->id,
                ],
            ],
        ];
    }

    /**
     * Return total quantity.
     *
     * @return int
     */
    public function totalQuantity()
    {
        $total = 0;

        foreach ($this->product->variants as $variant) {
            $inventoryIndex = $variant->totalQuantity();

            $total += $inventoryIndex;
        }

        return $total;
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

        if ($preOrderProduct->isPreOrderable($cartItem->product, $cartItem->child?->product)) {
            return $preOrderProduct->isWithinPreOrderQuantity($cartItem->product, (int) $cartItem->quantity);
        }

        return parent::isItemHaveQuantity($cartItem);
    }
}
