<!--
    Injected into the admin order page. The relation itself is the shared partial, so the
    admin and the customer are told the same story in the same shape.
-->
@if ($order->hasPreOrderItems() || $order->settled_pre_order_items->isNotEmpty())
    <div class="mt-4 px-4 py-4">
        @include('pre_order::components.order-relation', [
            'order' => $order,
            'relationOrderRoute' => fn ($orderId) => route('admin.sales.orders.view', $orderId),
        ])
    </div>
@endif
