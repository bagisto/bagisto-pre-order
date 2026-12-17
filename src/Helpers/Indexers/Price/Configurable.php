<?php

namespace Webkul\PreOrder\Helpers\Indexers\Price;

use Illuminate\Support\Collection;
use Webkul\Product\Helpers\Indexers\Price\Configurable as BaseConfigurable;

class Configurable extends BaseConfigurable
{
    /**
     * Variants the price index should be built from.
     *
     * Core skips every variant that is not saleable, which prices a pre-orderable
     * configurable at zero -- such a product is out of stock on all of its variants by
     * definition, so nothing is left to take a price from and the storefront ends up
     * showing "As low as $0.00". Pre-order variants are therefore priced as well.
     */
    protected function priceableVariants(): Collection
    {
        $variants = $this->product->variants;

        if (! $this->allowsPreOrderPricing()) {
            return $variants->filter(fn ($variant) => $variant->getTypeInstance()->isSaleable());
        }

        return $variants;
    }

    /**
     * Whether out-of-stock variants may still carry the parent's price.
     *
     * Only the store toggle and the product's own flag are read here, not the accept-until
     * window: a closed window stops new pre-orders, it does not change what the product
     * costs, and re-pricing it to zero the day the window shuts would be worse than
     * showing the real amount.
     */
    protected function allowsPreOrderPricing(): bool
    {
        return (bool) core()->getConfigData('pre-order.settings.general.enable_pre_order')
            && (bool) $this->product->allow_preorder;
    }

    /**
     * Minimal price of a variant, as core's own per-variant indexer reports it.
     */
    protected function variantMinimalPrice($variant): float
    {
        return (float) $variant->getTypeInstance()
            ->getPriceIndexer()
            ->setChannel($this->channel)
            ->setCustomerGroup($this->customerGroup)
            ->setProduct($variant)
            ->getMinimalPrice();
    }

    /**
     * Get product minimal price.
     *
     * @return float
     */
    public function getMinimalPrice($qty = null)
    {
        $prices = $this->priceableVariants()->map(fn ($variant) => $this->variantMinimalPrice($variant));

        return $prices->isEmpty() ? 0 : $prices->min();
    }

    /**
     * Get product regular minimal price.
     *
     * @return float
     */
    public function getRegularMinimalPrice()
    {
        $prices = $this->priceableVariants()->map(fn ($variant) => (float) $variant->price);

        return $prices->isEmpty() ? 0 : $prices->min();
    }

    /**
     * Get product maximum price.
     *
     * @return float
     */
    public function getMaximumPrice()
    {
        $prices = $this->priceableVariants()->map(fn ($variant) => $this->variantMinimalPrice($variant));

        return $prices->isEmpty() ? 0 : $prices->max();
    }

    /**
     * Get product regular maximum price.
     *
     * @return float
     */
    public function getRegularMaximumPrice()
    {
        $prices = $this->priceableVariants()->map(fn ($variant) => (float) $variant->price);

        return $prices->isEmpty() ? 0 : $prices->max();
    }
}
