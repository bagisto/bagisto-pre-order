@php
    $preOrderPercent = core()->getConfigData('pre-order.settings.general.pre_order_type') == 'partial'
        ? core()->getConfigData('pre-order.settings.general.percent')
        : null;

    $preOrderAvailability = $product->preorder_availability
        && \Carbon\Carbon::parse($product->preorder_availability) > \Carbon\Carbon::now()
            ? core()->formatDate(\Carbon\Carbon::parse($product->preorder_availability), 'F d, Y')
            : null;

    $preOrderHeadline = $preOrderPercent
        ? trans('pre_order::app.shop.customers.account.orders.percent-to-pay', ['percent' => $preOrderPercent])
        : null;

    $preOrderChip = $preOrderAvailability
        ? trans('pre_order::app.shop.products.available-on', ['date' => $preOrderAvailability])
        : null;

    $preOrderMessageText = core()->getConfigData('pre-order.settings.general.message');
@endphp

@if (
    $product->type == 'simple'
    && app(\Webkul\PreOrder\Helpers\Product::class)->isPreOrderable($product)
)
    @include('pre_order::components.preorder-card', [
        'preOrderSpacing' => 'mt-4 max-sm:mt-3',
        'preOrderHeadline' => $preOrderHeadline,
        'preOrderMessageText' => $preOrderMessageText,
        'preOrderChip' => $preOrderChip,
    ])
@elseif (
    $product->type == 'configurable'
    && core()->getConfigData('pre-order.settings.general.enable_pre_order')
    && $product->allow_preorder
    && app(\Webkul\PreOrder\Helpers\Product::class)->isWithinPreOrderWindow()
)
    @php
        $preOrderVariantIds = $product->variants
            ->filter(fn ($variant) => $variant->getTypeInstance()->totalQuantity() <= 0)
            ->pluck('id')
            ->values();
    @endphp

    @if ($preOrderVariantIds->isNotEmpty())
        <v-preorder-configurable-label></v-preorder-configurable-label>

        @push('scripts')
            <script
                type="text/x-template"
                id="v-preorder-configurable-label-template"
            >
                <div v-show="isPreOrder">
                    @include('pre_order::components.preorder-card', [
                        'preOrderSpacing' => 'mt-4 max-sm:mt-3',
                        'preOrderHeadline' => $preOrderHeadline,
                        'preOrderMessageText' => $preOrderMessageText,
                        'preOrderChip' => $preOrderChip,
                    ])
                </div>
            </script>

            <script type="module">
                app.component('v-preorder-configurable-label', {
                    template: '#v-preorder-configurable-label-template',

                    data() {
                        return {
                            selectedVariant: 0,
                            preOrderVariantIds: @json($preOrderVariantIds),
                        };
                    },

                    computed: {
                        isPreOrder() {
                            return this.preOrderVariantIds.includes(Number(this.selectedVariant));
                        },
                    },

                    created() {
                        this.$emitter.on('configurable-variant-selected-event', (variantId) => {
                            this.selectedVariant = variantId;
                        });
                    },
                });
            </script>
        @endpush
    @endif
@endif
