<!--
    What is still owed on one line of the order.

    Only a pre-ordered line owes anything, so an ordinary product reads "--" rather than
    "$0.00", which used to suggest the column meant something for it. The amount no longer
    waits for an invoice either: it is known the moment the reservation is placed, and
    hiding it until then hid the one number the customer came to this column for.

    @param  \Webkul\Sales\Models\OrderItem  $item
    @param  \Illuminate\Support\Collection  $preOrderItems  keyed by order item id
-->
@php
    $itemPreOrder = $preOrderItems->get($item->id);
@endphp

@if (! $itemPreOrder || $itemPreOrder->status === \Webkul\PreOrder\Contracts\PreOrderItem::STATUS_CANCELED)
    <span class="pre-order-muted">&mdash;</span>
@elseif ($itemPreOrder->status === \Webkul\PreOrder\Contracts\PreOrderItem::STATUS_COMPLETED)
    {{ core()->formatPrice(0) }}
@else
    {{ core()->formatPrice($itemPreOrder->base_remaining_amount) }}
@endif
