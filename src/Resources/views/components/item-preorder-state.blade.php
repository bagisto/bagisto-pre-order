<!--
    What the customer can do about one pre-ordered line: pay the balance once the item has
    arrived, or nothing at all while it has not. Desktop and the mobile accordion carried
    two copies of this, which had already drifted apart in markup.

    @param  \Webkul\Sales\Models\Order      $order
    @param  \Webkul\Sales\Models\OrderItem  $item
    @param  \Illuminate\Support\Collection  $preOrderItems  keyed by order item id
-->
@php
    $itemPreOrder = $preOrderItems->get($item->id);

    /* False for an item that was never pre-ordered, and for one already paid in full. */
    $itemPreOrderState = $itemPreOrder
        ? $preOrderItemRepository->canBeComplete($item)
        : false;
@endphp

@if (
    $itemPreOrderState
    && $order->status != 'closed'
    && ! $itemPreOrder->payment_order_item_id
    && $itemPreOrderState['condition']
)
    @if ($itemPreOrderState['isInStock'])
        @include('pre_order::components.complete-preorder-link', ['preOrderItem' => $itemPreOrder])
    @else
        @include('pre_order::components.awaiting-stock-note')
    @endif
@endif
