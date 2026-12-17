@component('shop::emails.layout')
    @php
        $mailProduct = $item->order_item->product;

        /* A guest pays through the tokenised link; a customer goes through their order page. */
        $mailCompleteUrl = $item->order->is_guest
            ? route('shop.pre_order.complete', ['token' => $item->token])
            : route('shop.customers.account.orders.view', ['id' => $item->order_id]);
    @endphp

    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
        @include('pre_order::emails.partials.heading', [
            'headline' => trans('pre_order::app.mail.in-stock.subject'),
            'name' => $item->order->customer_full_name,
        ])

        <tr>
            <td style="padding: 14px 0 0 0; font-size: 16px; line-height: 26px; color: #475467;">
                {!!
                    trans('pre_order::app.mail.in-stock.info', [
                        'name' => $mailProduct
                            ? '<a style="color: #2563eb; text-decoration: none; font-weight: 600;" href="'.route('shop.product_or_category.index', $mailProduct->url_key).'">'.$item->order_item->name.'</a>'
                            : $item->order_item->name,
                        'link' => $mailCompleteUrl,
                    ])
                !!}
            </td>
        </tr>

        @include('pre_order::emails.partials.product', ['item' => $item])

        @if ($item->base_remaining_amount > 0)
            @include('pre_order::emails.partials.amounts', ['item' => $item, 'showPaid' => true])

            @include('pre_order::emails.partials.button', [
                'url' => $mailCompleteUrl,
                'label' => trans('pre_order::app.mail.reminder.complete'),
            ])
        @endif
    </table>
@endcomponent
