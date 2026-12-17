<?php

use Webkul\Faker\Helpers\Product as ProductFaker;
use Webkul\PreOrder\Helpers\Product as PreOrderProduct;
use Webkul\PreOrder\Tests\PreOrderTestCase;

uses(PreOrderTestCase::class);

function preOrderHelper(): PreOrderProduct
{
    return app(PreOrderProduct::class);
}

function productWithPreOrderQty(?string $quantity): object
{
    $product = (new ProductFaker)->getSimpleProductFactory()->create();

    $product->preorder_qty = $quantity;

    return $product;
}

it('accepts pre-orders when no cut-off is configured', function () {
    $this->setPreOrderConfig('accept_until', null);

    expect(preOrderHelper()->isWithinPreOrderWindow())->toBeTrue();
});

it('accepts pre-orders on the cut-off day itself', function () {
    $this->setPreOrderConfig('accept_until', now()->toDateString());

    expect(preOrderHelper()->isWithinPreOrderWindow())->toBeTrue();
});

it('stops accepting pre-orders after the cut-off', function () {
    $this->setPreOrderConfig('accept_until', now()->subDay()->toDateString());

    expect(preOrderHelper()->isWithinPreOrderWindow())->toBeFalse();
});

it('ignores a cut-off it cannot read', function () {
    $this->setPreOrderConfig('accept_until', 'not-a-date');

    expect(preOrderHelper()->isWithinPreOrderWindow())->toBeTrue();
});

it('refuses to pre-order once the cut-off has passed', function () {
    $this->enablePreOrdering();

    $this->setPreOrderConfig('accept_until', now()->subDay()->toDateString());

    $product = productWithPreOrderQty(null);

    $product->allow_preorder = true;

    $outOfStock = new class
    {
        public function totalQuantity(): int
        {
            return 0;
        }
    };

    expect(preOrderHelper()->isPreOrderable($product, $outOfStock))->toBeFalse();
});

it('has no quantity limit when neither the product nor the store sets one', function () {
    $this->setPreOrderConfig('max_qty', null);

    $product = productWithPreOrderQty(null);

    expect(preOrderHelper()->getMaxPreOrderQuantity($product))->toBeNull()
        ->and(preOrderHelper()->isWithinPreOrderQuantity($product, 999))->toBeTrue();
});

it('falls back to the configured maximum quantity', function () {
    $this->setPreOrderConfig('max_qty', 5);

    $product = productWithPreOrderQty(null);

    expect(preOrderHelper()->getMaxPreOrderQuantity($product))->toBe(5)
        ->and(preOrderHelper()->isWithinPreOrderQuantity($product, 5))->toBeTrue()
        ->and(preOrderHelper()->isWithinPreOrderQuantity($product, 6))->toBeFalse();
});

it('lets the product override the configured maximum quantity', function () {
    $this->setPreOrderConfig('max_qty', 5);

    $product = productWithPreOrderQty('2');

    expect(preOrderHelper()->getMaxPreOrderQuantity($product))->toBe(2)
        ->and(preOrderHelper()->isWithinPreOrderQuantity($product, 3))->toBeFalse();
});
