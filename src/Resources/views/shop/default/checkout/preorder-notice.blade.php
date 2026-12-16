@php
    /**
     * Built from the cart server side, so the notice needs no addition to the cart API
     * payload. A balance payment carries `pre_order_payment` in its additional data; a first
     * pre-order is an out-of-stock item whose product allows pre-ordering.
     */
    $preOrderCart = cart()->getCart();

    $hasBalancePayment = false;

    $hasPreOrderItem = false;

    if (
        $preOrderCart
        && core()->getConfigData('pre-order.settings.general.enable_pre_order')
    ) {
        foreach ($preOrderCart->items as $preOrderCartItem) {
            if (! empty($preOrderCartItem->additional['pre_order_payment'])) {
                $hasBalancePayment = true;

                continue;
            }

            $preOrderStockProduct = $preOrderCartItem->type == 'configurable' && $preOrderCartItem->child
                ? $preOrderCartItem->child->product
                : $preOrderCartItem->product;

            if (app(\Webkul\PreOrder\Helpers\Product::class)->isPreOrderable($preOrderCartItem->product, $preOrderStockProduct)) {
                $hasPreOrderItem = true;
            }
        }
    }

    $preOrderPercent = core()->getConfigData('pre-order.settings.general.pre_order_type') == 'partial'
        ? core()->getConfigData('pre-order.settings.general.percent')
        : null;
@endphp

@if ($hasPreOrderItem || $hasBalancePayment)
    @include('pre_order::components.preorder-card', [
        'preOrderSpacing' => 'mb-4 max-sm:mb-3 mt-4 max-sm:mt-3',
        'preOrderHeadline' => $hasPreOrderItem && $preOrderPercent
            ? trans('pre_order::app.shop.customers.account.orders.percent-to-pay', ['percent' => $preOrderPercent])
            : null,
        'preOrderMessageText' => $hasBalancePayment
            ? trans('pre_order::app.shop.customers.account.orders.complete-preorder')
            : core()->getConfigData('pre-order.settings.general.message'),
    ])
@endif
