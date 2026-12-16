@php
    /**
     * Shared pre-order card. Included as `pre_order::components.preorder-card` with
     * `preOrderHeadline`, `preOrderMessageText`, `preOrderChip` and `preOrderSpacing`;
     * the prefixed names keep it from colliding with the including view's variables.
     *
     * The `preorder-card-*` classes live in this package's stylesheet, which the event
     * service provider loads on both the admin and the storefront layouts.
     */
    $preOrderHeadline = $preOrderHeadline ?? null;

    $preOrderMessageText = $preOrderMessageText ?? null;

    $preOrderChip = $preOrderChip ?? null;

    $preOrderSpacing = $preOrderSpacing ?? 'mt-3 max-sm:mt-2';
@endphp

<div class="preorder-card {{ $preOrderSpacing }} flex overflow-hidden">
    <span class="preorder-card-accent"></span>

    <div class="flex w-full items-start gap-2.5 px-3 py-2.5 max-sm:gap-2 max-sm:px-2.5 max-sm:py-2">
        <span class="preorder-card-tile flex shrink-0 items-center justify-center">
            <span class="preorder-card-tile-icon icon-box-fill"></span>
        </span>

        <div class="flex w-full flex-col gap-1">
            <span class="flex flex-wrap items-center gap-x-2 gap-1">
                <span class="preorder-card-eyebrow w-max font-semibold uppercase">
                    @lang('pre_order::app.shop.products.preorder')
                </span>

                @if ($preOrderHeadline)
                    <span class="preorder-card-headline text-base font-semibold leading-5 max-sm:text-sm">
                        {{ $preOrderHeadline }}
                    </span>
                @endif
            </span>

            @if ($preOrderMessageText)
                <p class="preorder-card-message text-xs leading-5">
                    {{ $preOrderMessageText }}
                </p>
            @endif

            @if ($preOrderChip)
                <p class="preorder-card-chip flex w-max flex-wrap items-center gap-1 text-xs font-semibold leading-5 max-sm:w-full">
                    <span class="preorder-card-chip-icon icon-calendar"></span>

                    {!! $preOrderChip !!}
                </p>
            @endif
        </div>
    </div>
</div>
