<?php

use Webkul\Faker\Helpers\Product as ProductFaker;
use Webkul\PreOrder\Models\Product;
use Webkul\PreOrder\Tests\PreOrderTestCase;
use Webkul\Product\Models\ProductProxy;

uses(PreOrderTestCase::class);

function generalGroupCodes(Product $product): array
{
    $group = $product->attribute_family->attribute_groups()->where('code', 'general')->first();

    return $product->getEditableAttributes($group)->pluck('code')->toArray();
}

it('offers the pre-order attributes on a simple product when pre-ordering is on', function () {
    $this->enablePreOrdering(true);

    $product = Product::findOrFail((new ProductFaker)->getSimpleProductFactory()->create()->id);

    expect(generalGroupCodes($product))->toContain('allow_preorder', 'preorder_qty', 'preorder_availability');
});

it('hides the pre-order attributes when pre-ordering is off', function () {
    $this->enablePreOrdering(false);

    $product = Product::findOrFail((new ProductFaker)->getSimpleProductFactory()->create()->id);

    expect(generalGroupCodes($product))
        ->not->toContain('allow_preorder')
        ->not->toContain('preorder_qty')
        ->not->toContain('preorder_availability');
});

it('hides the pre-order attributes on a type that cannot be pre-ordered', function () {
    $this->enablePreOrdering(true);

    $product = Product::findOrFail((new ProductFaker)->getSimpleProductFactory()->create()->id);

    $product->type = 'bundle';

    expect($product->allowsPreOrderAttributes())->toBeFalse()
        ->and(generalGroupCodes($product))->not->toContain('allow_preorder');
});

it('resolves the product contract to the pre-order model', function () {
    expect(ProductProxy::modelClass())->toBe(Product::class);
});
