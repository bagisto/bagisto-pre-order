<a
    class="pre-order-cta"
    href="{{ route('shop.pre_order.complete', $preOrderItem->token) }}"
>
    <svg
        class="pre-order-cta-icon"
        viewBox="0 0 24 24"
        fill="none"
        aria-hidden="true"
    >
        <rect
            x="2.5"
            y="5"
            width="19"
            height="14"
            rx="2.5"
            stroke="currentColor"
            stroke-width="2"
        />

        <path
            d="M2.5 9.5H21.5"
            stroke="currentColor"
            stroke-width="2"
        />

        <path
            d="M6 14.5H10"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
        />
    </svg>

    <span class="pre-order-cta-label">
        @lang('pre_order::app.shop.customers.account.orders.complete-preorder')

        <span class="pre-order-cta-amount">
            {{ core()->formatBasePrice($preOrderItem->base_remaining_amount) }}
        </span>
    </span>

    <svg
        class="pre-order-cta-arrow"
        viewBox="0 0 24 24"
        fill="none"
        aria-hidden="true"
    >
        <path
            d="M5 12H19M19 12L13 6M19 12L13 18"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
        />
    </svg>
</a>
