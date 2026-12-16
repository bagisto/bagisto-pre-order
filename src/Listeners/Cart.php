<?php

namespace Webkul\PreOrder\Listeners;

use Webkul\Checkout\Facades\Cart as CartFacade;
use Webkul\PreOrder\Helpers\Product as PreOrderProduct;
use Webkul\PreOrder\Repositories\PreOrderItemRepository;
use Webkul\Product\Repositories\ProductRepository;

class Cart
{
    /**
     * Create a new customer event listener instance.
     *
     * @return void
     */
    public function __construct(
        protected PreOrderItemRepository $preOrderItemRepository,
        protected ProductRepository $productRepository,
    ) {}

    /**
     * Before product added to the cart.
     *
     * @param  mixed  $cartItem
     */
    public function cartItemAddBefore($productId)
    {
        $data = request()->all();

        if (isset($data['pre_order_payment'])) {
            $this->guardBalanceIsAlone($data);

            return;
        }

        if ($this->isBuyNowBasketMirror()) {
            return;
        }

        if ($this->haveCompletePreorderProduct()) {
            throw new \Exception(trans('pre_order::app.shop.checkout.cart.error.product-not-added'));
        }

        $product = $this->productRepository->find($productId);

        if (! $product) {
            return;
        }

        /**
         * The pre-order settings sit on the configurable parent while the stock sits on the
         * selected variant, so the two are kept apart: reading `preorder_qty` off the variant
         * silently dropped the per-product limit for every configurable product.
         */
        $stockProduct = $product;

        if ($product->type == 'configurable') {
            if (! isset($data['selected_configurable_option'])) {
                return;
            }

            $stockProduct = $this->productRepository->find($data['selected_configurable_option']);

            if (! $stockProduct) {
                return;
            }
        }

        if (
            $stockProduct->getTypeInstance()->totalQuantity() > 0
            || ! $product->allow_preorder
        ) {
            return;
        }

        if (! isset($data['quantity'])) {
            $data['quantity'] = 1;
        }

        $quantity = (int) $data['quantity'];

        if ($cart = CartFacade::getCart()) {
            $cartItem = $cart->items()->where('product_id', $productId)->first();

            if ($cartItem) {
                $quantity += (int) $cartItem->quantity;
            }
        }

        if (! app(PreOrderProduct::class)->isWithinPreOrderQuantity($product, $quantity)) {
            throw new \Exception(trans('pre_order::app.shop.checkout.cart.error.quantity-error'));
        }
    }

    /**
     * Whether this add is core's basket copy of a Buy Now product, already checked against the Buy Now cart.
     */
    protected function isBuyNowBasketMirror(): bool
    {
        if (! request()->boolean('is_buy_now')) {
            return false;
        }

        return ! CartFacade::getCart()?->is_buy_now;
    }

    /**
     * A balance payment has to be checked out on its own.
     *
     * Every item in the cart is repriced to the outstanding amount once a balance is added,
     * so anything else sharing the cart would be sold for the balance instead of its own
     * price. The earlier `> 1` let exactly one other product through.
     *
     * Re-adding the same balance is allowed: the storefront button can be clicked twice, and
     * that is not an attempt to mix products.
     */
    protected function guardBalanceIsAlone(array $data): void
    {
        if (! $cart = CartFacade::getCart()) {
            return;
        }

        $orderItemId = $data['order_item_id'] ?? null;

        foreach ($cart->items()->get() as $item) {
            if (empty($item->additional['pre_order_payment'])) {
                throw new \Exception(trans('pre_order::app.shop.checkout.cart.error.preorder-payment'));
            }

            if (($item->additional['order_item_id'] ?? null) != $orderItemId) {
                throw new \Exception(trans('pre_order::app.shop.checkout.cart.error.preorder-payment'));
            }
        }
    }

    /**
     * Check if pre-order product.
     *
     * @param  int  $productId
     * @return void
     */
    public function haveCompletePreorderProduct()
    {
        if (! $cart = CartFacade::getCart()) {
            return false;
        }

        foreach ($cart->items()->get() as $item) {
            if (isset($item->additional['pre_order_payment'])) {
                return true;
            }
        }

        return false;
    }

    /**
     * Before product update to the cart.
     *
     * @param  CartItem  $item
     * @return void
     */
    public function cartItemUpdateBefore($item)
    {
        if (isset($item->additional['pre_order_payment'])) {
            throw new \Exception(trans('pre_order::app.shop.checkout.cart.error.quantity-update-error'));
        }

        $quantities = request()->get('qty');

        if (! is_array($quantities) || ! isset($quantities[$item->id])) {
            return;
        }

        $product = $item->product;

        if (! $product) {
            return;
        }

        /**
         * As in `cartItemAddBefore`: the flag and the limit belong to the parent, the stock
         * to the variant. A configurable used to be read off its variant, whose
         * `allow_preorder` is always empty -- the check then returned here and no limit was
         * ever applied on update.
         */
        $stockProduct = $item->type == 'configurable' && $item->child
            ? $item->child->product
            : $product;

        if (
            ! $stockProduct
            || $stockProduct->totalQuantity() > 0
            || ! $product->allow_preorder
        ) {
            return;
        }

        if (! app(PreOrderProduct::class)->isWithinPreOrderQuantity($product, (int) $quantities[$item->id])) {
            throw new \Exception(trans('pre_order::app.shop.checkout.cart.error.quantity-error'));
        }
    }

    /**
     * After product added to the cart.
     *
     * @param  mixed  $cartItem
     * @return void
     */
    public function cartItemAddAfter($cart)
    {
        if (core()->getConfigData('pre-order.settings.general.enable_pre_order')) {
            if (! request()->input('order_item_id')) {

                foreach ($cart->items as $cartItem) {
                    $product = $cartItem->product;

                    if ($product) {
                        /**
                         * Pre-order settings live on the configurable parent, so the parent's
                         * values decide whether the selected variant is pre-orderable.
                         */
                        $allowPreorder = $product->allow_preorder;

                        if ($product->type == 'configurable') {
                            if (! isset($cartItem['additional']['selected_configurable_option'])) {
                                continue;
                            }

                            $variant = $this->productRepository->find($cartItem['additional']['selected_configurable_option']);

                            if (! $variant) {
                                continue;
                            }

                            $parentProduct = $this->productRepository->find($variant->parent_id);

                            $allowPreorder = $parentProduct?->allow_preorder;

                            $product = $variant;
                        }

                        /**
                         * Each item is priced independently -- an in-stock or non-preorder item
                         * must be skipped, not abort the loop, otherwise later pre-order items
                         * keep their full price instead of the configured partial amount.
                         */
                        if (
                            $product->totalQuantity() > 0
                            || ! $allowPreorder
                        ) {
                            continue;
                        }

                        if (core()->getConfigData('pre-order.settings.general.pre_order_type') == 'partial') {
                            if (is_null(core()->getConfigData('pre-order.settings.general.percent'))) {
                                $preOrderPercentage = 0;
                            } else {
                                $preOrderPercentage = core()->getConfigData('pre-order.settings.general.percent');
                            }
                        } else {
                            $preOrderPercentage = 100;
                        }

                        $productPrice = ($product->getTypeInstance()->getMinimalPrice() * $preOrderPercentage) / 100;

                        $cartItem->custom_price = $productPrice;

                        $cartItem->save();
                    }
                }
            } else {
                /**
                 * order_item_id is request supplied, so the lookup can miss; the ordered
                 * quantity also divides the remaining amount and must be non-zero.
                 */
                $preOrderItem = $this->preOrderItemRepository->findOneByField('order_item_id', request()->input('order_item_id'));

                $qtyOrdered = $preOrderItem?->order_item?->qty_ordered;

                if ($qtyOrdered) {
                    $productPrice = $preOrderItem->base_remaining_amount / $qtyOrdered;

                    /**
                     * Only the balance item is repriced. Repricing the whole cart sold any
                     * other product for the outstanding amount instead of its own price.
                     */
                    foreach ($cart->items as $cartItem) {
                        if (empty($cartItem->additional['pre_order_payment'])) {
                            continue;
                        }

                        $cartItem->custom_price = $productPrice;

                        $cartItem->save();
                    }
                }
            }

            CartFacade::refreshCart();
            CartFacade::collectTotals();
        }
    }
}
