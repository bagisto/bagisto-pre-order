<?php

use Webkul\Faker\Helpers\Product as ProductFaker;
use Webkul\PreOrder\Helpers\Product as PreOrderProduct;
use Webkul\PreOrder\Tests\PreOrderTestCase;

uses(PreOrderTestCase::class);

function preOrderableProduct(array $attributes = [])
{
    return (new ProductFaker([
        'attributes' => $attributes,
    ]))->getSimpleProductFactory()->create();
}

it('does not pre-order a product that does not allow it', function () {
    $this->enablePreOrdering();

    $product = preOrderableProduct();

    expect(app(PreOrderProduct::class)->isPreOrderable($product))->toBeFalse();
});

it('does not pre-order when pre-ordering is switched off', function () {
    $this->enablePreOrdering(false);

    $product = preOrderableProduct();

    $product->allow_preorder = true;

    expect(app(PreOrderProduct::class)->isPreOrderable($product))->toBeFalse();
});

it('does not pre-order a product that is still in stock', function () {
    $this->enablePreOrdering();

    $product = preOrderableProduct();

    $product->allow_preorder = true;

    expect($product->getTypeInstance()->totalQuantity())->toBeGreaterThan(0)
        ->and(app(PreOrderProduct::class)->isPreOrderable($product))->toBeFalse();
});

it('reads the stock of the given stock product rather than the parent', function () {
    $this->enablePreOrdering();

    $parent = preOrderableProduct();

    $parent->allow_preorder = true;

    $outOfStock = new class
    {
        public function totalQuantity(): int
        {
            return 0;
        }
    };

    expect(app(PreOrderProduct::class)->isPreOrderable($parent, $outOfStock))->toBeTrue();
});
