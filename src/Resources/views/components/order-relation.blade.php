<!--
    The two orders a pre-order is paid across, side by side, with the one being looked at
    marked. Shared by the admin order page and the customer's own order page so both tell the
    story the same way.

    Everything is worked out from the order itself rather than from a loop variable, so the
    partial can be dropped anywhere on either page.

    @param  \Webkul\PreOrder\Models\Order  $order
-->
@php
    $relationItems = $order->hasPreOrderItems()
        ? $order->pre_order_items
        : $order->settled_pre_order_items;
@endphp

@if ($relationItems->isNotEmpty())
    <div class="flex flex-col gap-4">
        @foreach ($relationItems as $relationItem)
            @php
                $relationCompleted = $relationItem->status === \Webkul\PreOrder\Contracts\PreOrderItem::STATUS_COMPLETED;

                $reservationOrderId = $relationItem->order_id;

                $balanceOrderId = $relationItem->payment_order_item?->order_id;

                $relationRows = [
                    [
                        'label' => trans('pre_order::app.admin.orders.reservation'),
                        'order' => $reservationOrderId,
                        'amount' => core()->formatBasePrice($relationItem->base_paid_amount),
                        'state' => trans('pre_order::app.admin.orders.paid'),
                        'settled' => true,
                        'current' => $reservationOrderId == $order->id,
                    ], [
                        'label' => trans('pre_order::app.admin.orders.balance'),
                        'order' => $balanceOrderId,
                        'amount' => core()->formatBasePrice($relationItem->base_remaining_amount),
                        'state' => $relationCompleted
                            ? trans('pre_order::app.admin.orders.paid')
                            : ($balanceOrderId
                                ? trans('pre_order::app.admin.orders.awaiting-payment')
                                : trans('pre_order::app.admin.orders.not-raised')),
                        'settled' => $relationCompleted,
                        'current' => $balanceOrderId && $balanceOrderId == $order->id,
                    ],
                ];
            @endphp

            <div class="pre-order-panel">
                <div class="pre-order-panel-head flex flex-wrap items-center justify-between gap-2 px-4 py-3">
                    <div class="flex flex-wrap items-baseline gap-x-2 gap-y-1">
                        <p class="pre-order-panel-title text-base">
                            @lang('pre_order::app.shop.customers.account.orders.preorder-information')
                        </p>

                        @if ($relationItem->order_item?->name)
                            <span class="pre-order-panel-subtle">
                                {{ $relationItem->order_item->name }} &middot; {{ $relationItem->type_label }}
                            </span>
                        @endif
                    </div>

                    <span class="pre-order-panel-status pre-order-panel-status-{{ $relationItem->status }}">
                        {{ $relationItem->status_label }}
                    </span>
                </div>

                <div class="pre-order-panel-scroll">
                    <table class="pre-order-panel-table">
                        <thead>
                            <tr>
                                <th></th>
                                <th>@lang('pre_order::app.admin.datagrid.order-id')</th>
                                <th>@lang('pre_order::app.admin.orders.amount')</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($relationRows as $relationRow)
                                <tr @class(['pre-order-panel-row-current' => $relationRow['current']])>
                                    <td class="pre-order-panel-row-label">
                                        {{ $relationRow['label'] }}
                                    </td>

                                    <td data-label="@lang('pre_order::app.admin.datagrid.order-id')">
                                        @if (! $relationRow['order'])
                                            <span class="pre-order-panel-subtle">&mdash;</span>
                                        @elseif ($relationRow['current'])
                                            <span class="pre-order-panel-here">
                                                #{{ $relationRow['order'] }} &middot; @lang('pre_order::app.admin.orders.this-order')
                                            </span>
                                        @else
                                            <a
                                                class="pre-order-panel-link"
                                                href="{{ $relationOrderRoute($relationRow['order']) }}"
                                            >
                                                #{{ $relationRow['order'] }}
                                            </a>
                                        @endif
                                    </td>

                                    <td
                                        class="pre-order-panel-amount"
                                        data-label="@lang('pre_order::app.admin.orders.amount')"
                                    >
                                        {{ $relationRow['amount'] }}
                                    </td>

                                    <td data-label="@lang('pre_order::app.admin.datagrid.status')">
                                        <span @class([
                                            'pre-order-panel-state',
                                            'pre-order-panel-state-done' => $relationRow['settled'],
                                        ])>
                                            {{ $relationRow['state'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </div>
@endif
