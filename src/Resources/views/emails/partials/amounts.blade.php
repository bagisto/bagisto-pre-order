<!--
    The money, laid out so it can be read at a glance: what has been paid, and what is still
    owed. The outstanding figure is the one the customer has to act on, so it carries the
    weight.

    @param  \Webkul\PreOrder\Models\PreOrderItem  $item
    @param  bool  $showPaid
-->
@php
    $showPaid ??= true;
@endphp

<tr>
    <td style="padding: 12px 0 0 0;">
        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-radius: 10px; background-color: #f9fafb;">
            @if ($showPaid)
                <tr>
                    <td style="padding: 14px 16px 6px 16px; font-size: 14px; line-height: 20px; color: #667085;">
                        @lang('pre_order::app.mail.paid')
                    </td>
                    <td align="right" style="padding: 14px 16px 6px 16px; font-size: 14px; line-height: 20px; color: #344054; font-weight: 600; white-space: nowrap;">
                        {{ core()->formatBasePrice($item->base_paid_amount) }}
                    </td>
                </tr>
            @endif

            <tr>
                <td style="padding: {{ $showPaid ? '6px' : '14px' }} 16px 14px 16px; font-size: 15px; line-height: 22px; color: #101828; font-weight: 600;">
                    @lang('pre_order::app.mail.due')
                </td>
                <td align="right" style="padding: {{ $showPaid ? '6px' : '14px' }} 16px 14px 16px; font-size: 20px; line-height: 24px; color: #2563eb; font-weight: 700; white-space: nowrap;">
                    {{ core()->formatBasePrice($item->base_remaining_amount) }}
                </td>
            </tr>
        </table>
    </td>
</tr>
