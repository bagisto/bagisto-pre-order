<?php

namespace Webkul\PreOrder\Models;

use Illuminate\Support\Collection;
use Webkul\Product\Models\Product as BaseProduct;

class Product extends BaseProduct
{
    /**
     * Attributes seeded by this module.
     */
    public const PRE_ORDER_ATTRIBUTES = [
        'allow_preorder',
        'preorder_qty',
        'preorder_availability',
    ];

    /**
     * Product types that can be pre-ordered.
     */
    public const PRE_ORDERABLE_TYPES = [
        'simple',
        'configurable',
    ];

    /**
     * Hide the pre-order attributes unless they apply to this product.
     *
     * The attributes are attached to every attribute family's General group, so without
     * this they would show on a bundle or a downloadable product, and on every product
     * while pre-ordering is switched off. Filtering here rather than in a copy of the admin
     * product-edit view keeps the rule in one place for every caller.
     */
    public function getEditableAttributes($group = null, $skipSuperAttribute = true): Collection
    {
        $attributes = parent::getEditableAttributes($group, $skipSuperAttribute);

        if ($this->allowsPreOrderAttributes()) {
            return $attributes;
        }

        return $attributes->whereNotIn('code', self::PRE_ORDER_ATTRIBUTES);
    }

    /**
     * Whether the pre-order attributes are meaningful for this product.
     */
    public function allowsPreOrderAttributes(): bool
    {
        return (bool) core()->getConfigData('pre-order.settings.general.enable_pre_order')
            && in_array($this->type, self::PRE_ORDERABLE_TYPES);
    }
}
