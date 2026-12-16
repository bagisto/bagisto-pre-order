<?php

namespace Webkul\PreOrder\Helpers;

use Carbon\Carbon;
use Webkul\Product\Repositories\ProductRepository;

class Product
{
    /**
     * Create a new customer event listener instance.
     *
     * @return void
     */
    public function __construct(
        protected ProductRepository $productRepository,
    ) {}

    /**
     * Determine whether an item may bypass stock validation as a pre-order.
     *
     * Pre-ordering is only for out-of-stock items, so an allow_preorder product that is
     * still in stock must be validated against inventory like any other product.
     *
     * For configurable products allow_preorder lives on the parent while the stock lives
     * on the selected variant, hence the separate $stockProduct.
     *
     * @param  Product  $product
     * @param  Product|null  $stockProduct
     */
    public function isPreOrderable($product, $stockProduct = null): bool
    {
        if (! $product?->allow_preorder) {
            return false;
        }

        if (! core()->getConfigData('pre-order.settings.general.enable_pre_order')) {
            return false;
        }

        if (! $this->isWithinPreOrderWindow()) {
            return false;
        }

        $stockProduct ??= $product;

        return $stockProduct->totalQuantity() <= 0;
    }

    /**
     * Whether the store still accepts pre-orders today.
     *
     * The cut-off is inclusive: pre-ordering stops at the end of the configured day. An
     * unparsable value is ignored rather than closing the store's pre-orders by accident.
     */
    public function isWithinPreOrderWindow(): bool
    {
        $acceptUntil = core()->getConfigData('pre-order.settings.general.accept_until');

        if (empty($acceptUntil)) {
            return true;
        }

        try {
            return Carbon::parse($acceptUntil)->endOfDay() >= Carbon::now();
        } catch (\Exception $e) {
            report($e);

            return true;
        }
    }

    /**
     * How many units of this product may be pre-ordered.
     *
     * The product's own `preorder_qty` wins; the configured maximum applies to products that
     * do not carry one. `null` means no limit.
     *
     * @param  Product  $product
     */
    public function getMaxPreOrderQuantity($product): ?int
    {
        if (! empty($product->preorder_qty)) {
            return (int) $product->preorder_qty;
        }

        $maxQuantity = core()->getConfigData('pre-order.settings.general.max_qty');

        return empty($maxQuantity) ? null : (int) $maxQuantity;
    }

    /**
     * Whether the requested quantity fits the pre-order limit.
     *
     * @param  Product  $product
     */
    public function isWithinPreOrderQuantity($product, int $quantity): bool
    {
        $maxQuantity = $this->getMaxPreOrderQuantity($product);

        return $maxQuantity === null || $quantity <= $maxQuantity;
    }
}
