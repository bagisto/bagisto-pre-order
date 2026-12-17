<?php

namespace Webkul\PreOrder\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Webkul\CartRule\Repositories\CartRuleRepository;
use Webkul\Checkout\Facades\Cart;
use Webkul\PreOrder\Repositories\PreOrderItemRepository;
use Webkul\Product\Repositories\ProductRepository;
use Webkul\Sales\Repositories\OrderItemRepository;
use Webkul\Sales\Repositories\OrderRepository;

class PreOrderController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(
        protected CartRuleRepository $cartRuleRepository,
        protected OrderItemRepository $orderItemRepository,
        protected OrderRepository $orderRepository,
        protected PreOrderItemRepository $preOrderItemRepository,
        protected ProductRepository $productRepository,
    ) {}

    /**
     * Complete Pre-Order.
     *
     * @return Response
     */
    public function complete()
    {
        $preOrderItem = $this->preOrderItemRepository->findOneByField('token', request()->route('token'));

        /**
         * Resolved before the try block on purpose: abort() raises an HttpException, which
         * the catch below would otherwise swallow and turn into a redirect. An unknown
         * token is a missing resource, not a recoverable error.
         */
        if (! $preOrderItem) {
            abort(404);
        }

        try {
            if ($preOrderItem->payment_order_item_id != null) {
                throw new \Exception(trans('pre_order::app.shop.checkout.cart.error.payment-done'));
            }

            $orderItem = $this->orderItemRepository->findOrFail($preOrderItem->order_item_id);

            $orderData = $this->orderRepository->findOrFail($preOrderItem->order_id);

            $cartRuleData = null;

            if ($orderData->applied_cart_rule_ids != null) {
                $cartRuleData = $this->cartRuleRepository->findOrFail($orderData->applied_cart_rule_ids);
            }

            $canBeComplete = $this->preOrderItemRepository->canBeComplete($orderItem);

            if (
                ! $canBeComplete
                || ! $canBeComplete['isInStock']
                || ! $canBeComplete['condition']
            ) {
                session()->flash('error', trans('pre_order::app.shop.customers.account.orders.complete-preorder-error'));

                return request()->route('token') ? redirect()->route('shop.home.index') : back();
            }

            $data = [
                'pre_order_payment' => true,
                'order_item_id' => $preOrderItem->order_item_id,
                'product' => $orderItem->product_id,
                'quantity' => $orderItem->qty_ordered,
                'discounted_amount' => $orderItem->discount_amount,
                'is_configurable' => $orderItem->type == 'configurable',
            ];

            if (isset($cartRuleData->action_type)) {
                $data['discount_type'] = $cartRuleData->action_type;
            }

            if ($orderItem->type == 'configurable') {
                $data['selected_configurable_option'] = $orderItem->child->product_id;

                foreach ($this->productRepository->getSuperAttributes($orderItem->product) as $attribute) {
                    $data['super_attribute'][$attribute['id']] = $orderItem->child->product->{$attribute['code']};
                }
            }

            request()->merge([
                'order_item_id' => $preOrderItem->order_item_id,
                'pre_order_payment' => true,
            ]);

            $cart = Cart::addProduct($preOrderItem->order_item->product, $data);

            return $this->redirectToPayment($cart);
        } catch (\Exception $e) {
            if (! Str::contains($e->getMessage(), "Unknown column 'price' in 'field list'")) {
                session()->flash('error', trans($e->getMessage()));

                return redirect()->back();
            }

            return $this->redirectToPayment(Cart::getCart());
        }
    }

    /**
     * Send the customer to the checkout, but only once the balance is really in the cart.
     *
     * `addProduct()` returns the cart rather than the item it created, and the item can still
     * be dropped afterwards -- `collectTotals()` runs `validateItems()`, which removes an item
     * whose product has meanwhile been disabled. Redirecting blindly then lands the customer
     * on an empty checkout with no explanation, so the cart is checked first.
     *
     * @return RedirectResponse
     */
    protected function redirectToPayment($cart)
    {
        if ($this->hasBalanceItem($cart)) {
            return redirect()->route('shop.checkout.onepage.index');
        }

        session()->flash('error', trans('pre_order::app.shop.customers.account.orders.complete-preorder-error'));

        return redirect()->back();
    }

    /**
     * Whether the cart carries an item added to pay a pre-order balance.
     */
    protected function hasBalanceItem($cart): bool
    {
        if (! $cart) {
            return false;
        }

        foreach ($cart->items as $item) {
            if (! empty($item->additional['pre_order_payment'])) {
                return true;
            }
        }

        return false;
    }
}
