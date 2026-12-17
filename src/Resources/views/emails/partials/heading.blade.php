<!--
    The opening of every pre-order mail: a small coloured label, the headline, and the
    greeting. Kept in one partial so the three mails read as one family.

    @param  string  $headline
    @param  string  $name
-->
<tr>
    <td style="padding: 0 0 4px 0;">
        <span style="display: inline-block; font-size: 12px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; color: #2563eb; background-color: #eff4ff; border-radius: 999px; padding: 5px 12px;">
            @lang('pre_order::app.shop.products.preorder')
        </span>
    </td>
</tr>

<tr>
    <td style="padding: 16px 0 0 0; font-size: 26px; line-height: 34px; font-weight: 700; color: #101828;">
        {{ $headline }}
    </td>
</tr>

<tr>
    <td style="padding: 18px 0 0 0; font-size: 16px; line-height: 24px; color: #344054;">
        @lang('pre_order::app.mail.in-stock.dear', ['name' => $name]),
    </td>
</tr>
