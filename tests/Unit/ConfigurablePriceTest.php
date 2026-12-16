<?php

use Webkul\Customer\Repositories\CustomerGroupRepository;
use Webkul\Faker\Helpers\Product as ProductFaker;
use Webkul\PreOrder\Helpers\Indexers\Price\Configurable;
use Webkul\PreOrder\Tests\PreOrderTestCase;

uses(PreOrderTestCase::class);

/**
 * A configurable whose every variant is out of stock -- exactly the state a product has to
 * be in before it can be pre-ordered.
 *
 * The inventory *index* is zeroed as well, because that is what `totalQuantity()` reads --
 * emptying `product_inventories` alone leaves the variant saleable.
 */
function outOfStockConfigurable()
{
    $product = (new ProductFaker)->getConfigurableProductFactory()->create();

    foreach ($product->variants as $variant) {
        $variant->inventories()->update(['qty' => 0]);

        $variant->inventory_indices()->update(['qty' => 0]);
    }

    return $product->refresh();
}

function configurableMinimalPrice($product): float
{
    return (float) $product->getTypeInstance()
        ->getPriceIndexer()
        ->setChannel(core()->getCurrentChannel())
        ->setCustomerGroup(app(CustomerGroupRepository::class)->findOneByField('code', 'general'))
        ->setProduct($product)
        ->getMinimalPrice();
}

it('binds the package price indexer over the core one', function () {
    $product = outOfStockConfigurable();

    expect($product->getTypeInstance()->getPriceIndexer())
        ->toBeInstanceOf(Configurable::class);
});

it('prices a pre-orderable configurable from its out-of-stock variants', function () {
    $this->enablePreOrdering();

    $product = outOfStockConfigurable();

    $product->allow_preorder = true;

    $cheapestVariant = $product->variants->min('price');

    expect($cheapestVariant)->toBeGreaterThan(0)
        ->and(configurableMinimalPrice($product))->toBe((float) $cheapestVariant);
});

it('keeps core pricing when the product does not allow pre-ordering', function () {
    $this->enablePreOrdering();

    $product = outOfStockConfigurable();

    $product->allow_preorder = false;

    expect(configurableMinimalPrice($product))->toBe(0.0);
});

it('keeps core pricing when pre-ordering is switched off', function () {
    $this->enablePreOrdering(false);

    $product = outOfStockConfigurable();

    $product->allow_preorder = true;

    expect(configurableMinimalPrice($product))->toBe(0.0);
});

it('still prices a configurable that has saleable variants', function () {
    $this->enablePreOrdering();

    $product = (new ProductFaker)->getConfigurableProductFactory()->create();

    $product->allow_preorder = true;

    expect(configurableMinimalPrice($product))->toBe((float) $product->variants->min('price'));
});
