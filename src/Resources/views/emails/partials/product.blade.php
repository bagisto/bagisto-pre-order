<!--
    The reserved product: its picture, its name, and when it is expected.

    Laid out with a table rather than flex, because Outlook renders neither flex nor grid.
    The image is given a plain background and real alt text, so a client that will not draw
    it still shows what the mail is about.

    @param  \Webkul\PreOrder\Models\PreOrderItem  $item
    @param  bool  $showAvailability  Only while the item is still awaited -- saying "available
                                     on" in a mail that announces the arrival contradicts it.
-->
@php
    $showAvailability ??= false;

    $mailProduct = $item->order_item->product;

    $mailImage = $mailProduct
        ? (product_image()->getProductBaseImage($mailProduct)['small_image_url'] ?? null)
        : null;

    $mailAvailability = $showAvailability
        && $mailProduct?->preorder_availability
        && \Carbon\Carbon::parse($mailProduct->preorder_availability)->endOfDay() >= \Carbon\Carbon::now()
            ? core()->formatDate(\Carbon\Carbon::parse($mailProduct->preorder_availability), 'F d, Y')
            : null;
@endphp

<tr>
    <td style="padding: 26px 0 0 0;">
        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border: 1px solid #e4e7ec; border-radius: 10px; background-color: #ffffff;">
            <tr>
                @if ($mailImage)
                    <td width="88" style="padding: 16px 0 16px 16px; vertical-align: top;">
                        <img
                            src="{{ $mailImage }}"
                            alt="{{ $item->order_item->name }}"
                            width="72"
                            height="72"
                            style="display: block; width: 72px; height: 72px; border-radius: 8px; background-color: #f2f4f7; object-fit: cover;"
                        />
                    </td>
                @endif

                <td style="padding: 16px; vertical-align: top;">
                    <div style="font-size: 16px; line-height: 22px; font-weight: 600; color: #101828;">
                        {{ $item->order_item->name }}
                    </div>

                    <div style="padding-top: 6px; font-size: 14px; line-height: 20px; color: #667085;">
                        {{ $item->order_item->sku }}
                    </div>

                    @if ($mailAvailability)
                        <div style="padding-top: 10px; font-size: 13px; line-height: 18px; color: #2563eb; font-weight: 600;">
                            {!! trans('pre_order::app.shop.customers.account.orders.available-on', ['date' => $mailAvailability]) !!}
                        </div>
                    @endif
                </td>
            </tr>
        </table>
    </td>
</tr>
