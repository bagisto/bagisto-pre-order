<?php

namespace Webkul\PreOrder\Helpers;

use Webkul\Product\Contracts\Product;
use Webkul\Product\Helpers\ConfigurableOption as BaseConfigurableOptions;

class ConfigurableOption extends BaseConfigurableOptions
{
    /**
     * Minimum stock a variant needs to count as in stock.
     *
     * @var int
     */
    public const ONE = 1;

    /**
     * Returns the allowed variants.
     *
     * @param  Product  $product
     * @return array
     */
    public function getAllowedVariants($product)
    {
        if (count($this->allowedVariants)) {
            return $this->allowedVariants;
        }

        $variantCollection = $product->variants()
            ->with([
                'parent',
                'attribute_values',
                'price_indices',
                'inventory_indices',
                'images',
                'videos',
            ])
            ->get();

        foreach ($variantCollection as $variant) {
            if (
                core()->getConfigData('pre-order.settings.general.enable_pre_order')
                && $product->allow_preorder
                && $variant->totalQuantity() < self::ONE
            ) {
                $this->allowedVariants[] = $variant;
            } else {
                if ($variant->isSaleable()) {
                    $this->allowedVariants[] = $variant;
                }
            }
        }

        return $this->allowedVariants;
    }
}
