<!--
    The reserved item has not arrived yet, so there is nothing for the customer to do here.
    It was drawn as a secondary button, which invited a click that did nothing; it is a
    status note, so it reads as one.
-->
<span class="pre-order-note">
    <svg
        class="pre-order-note-icon"
        viewBox="0 0 24 24"
        fill="none"
        aria-hidden="true"
    >
        <circle
            cx="12"
            cy="12"
            r="9"
            stroke="currentColor"
            stroke-width="2"
        />

        <path
            d="M12 7.5V12L14.5 14"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
        />
    </svg>

    @lang('pre_order::app.shop.customers.account.orders.available-soon-for-preorder')
</span>
