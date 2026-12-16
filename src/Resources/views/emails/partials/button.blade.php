<!--
    A call to action built the way email needs one: a table cell with a background colour and
    a padded link, rather than a styled <button> that Outlook would drop.

    @param  string  $url
    @param  string  $label
-->
<tr>
    <td style="padding: 26px 0 0 0;">
        <table role="presentation" cellpadding="0" cellspacing="0" border="0">
            <tr>
                <td bgcolor="#2563eb" style="border-radius: 8px;">
                    <a
                        href="{{ $url }}"
                        style="display: inline-block; padding: 13px 26px; font-size: 15px; font-weight: 600; line-height: 20px; color: #ffffff; text-decoration: none; border-radius: 8px;"
                    >
                        {{ $label }}
                    </a>
                </td>
            </tr>
        </table>
    </td>
</tr>
