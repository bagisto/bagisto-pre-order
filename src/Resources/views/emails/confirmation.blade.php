@component('shop::emails.layout')
    @php
        $mailProduct = $item->order_item->product;
    @endphp

    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
        @include('pre_order::emails.partials.heading', [
            'headline' => trans('pre_order::app.mail.confirmation.subject'),
            'name' => $item->order->customer_full_name,
        ])

        <tr>
            <td style="padding: 14px 0 0 0; font-size: 16px; line-height: 26px; color: #475467;">
                {!!
                    trans('pre_order::app.mail.confirmation.info', [
                        'name' => $mailProduct
                            ? '<a style="color: #2563eb; text-decoration: none; font-weight: 600;" href="'.route('shop.product_or_category.index', $mailProduct->url_key).'">'.$item->order_item->name.'</a>'
                            : $item->order_item->name,
                        'paid' => core()->formatBasePrice($item->base_paid_amount),
                        'remaining' => core()->formatBasePrice($item->base_remaining_amount),
                    ])
                !!}
            </td>
        </tr>

        @include('pre_order::emails.partials.product', ['item' => $item, 'showAvailability' => true])

        @include('pre_order::emails.partials.amounts', ['item' => $item, 'showPaid' => true])

        <!-- A guest has no account page to send them to; their link arrives with the in-stock mail. -->
        @if (! $item->order->is_guest)
            @include('pre_order::emails.partials.button', [
                'url' => route('shop.customers.account.orders.view', ['id' => $item->order_id]),
                'label' => trans('pre_order::app.mail.view-order'),
            ])
        @endif

        <tr>
            <td style="padding: 26px 0 6px 0; font-size: 14px; line-height: 22px; color: #667085;">
                @lang('pre_order::app.mail.restock-note')
            </td>
        </tr>
    </table>
@endcomponent
