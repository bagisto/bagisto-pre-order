<?php

use Webkul\Attribute\Models\Attribute;
use Webkul\Faker\Helpers\Product as ProductFaker;
use Webkul\PreOrder\Tests\PreOrderTestCase;
use Webkul\Sales\Exceptions\InsufficientInventoryException;
use Webkul\Sales\Models\Order;
use Webkul\Sales\Models\OrderItem;
use Webkul\Sales\Repositories\OrderItemRepository;

uses(PreOrderTestCase::class);

/**
 * An out of stock simple product, optionally flagged as pre-orderable.
 */
function outOfStockProduct(bool $allowPreOrder)
{
    $product = (new ProductFaker)->getSimpleProductFactory()->create();

    if ($allowPreOrder) {
        $attribute = Attribute::where('code', 'allow_preorder')->firstOrFail();

        $channel = core()->getCurrentChannel()->code;

        $product->attribute_values()->updateOrCreate(
            ['attribute_id' => $attribute->id, 'channel' => $channel],
            [
                'boolean_value' => 1,
                'locale' => null,
                'unique_id' => implode('|', [$channel, $product->id, $attribute->id]),
            ],
        );
    }

    $product->inventories()->update(['qty' => 0]);

    $product->inventory_indices()->update(['qty' => 0]);

    return $product->refresh();
}

/**
 * An order item ordering the given quantity of the product.
 */
function orderItemFor($product, int $quantity): OrderItem
{
    return OrderItem::factory()->create([
        'order_id' => Order::factory()->create()->id,
        'product_id' => $product->id,
        'type' => $product->type,
        'sku' => $product->sku,
        'name' => $product->name,
        'qty_ordered' => $quantity,
    ]);
}

// ============================================================================
// Place Order
// ============================================================================

it('reserves an out of stock pre-order instead of refusing it', function () {
    $this->enablePreOrdering();

    $product = outOfStockProduct(true);

    expect($product->inventories)->not->toBeEmpty();

    app(OrderItemRepository::class)->manageInventory(orderItemFor($product, 3));

    expect((int) $product->ordered_inventories()->sum('qty'))->toBe(3);
});

it('still refuses an out of stock product that does not allow pre-ordering', function () {
    $this->enablePreOrdering();

    $product = outOfStockProduct(false);

    app(OrderItemRepository::class)->manageInventory(orderItemFor($product, 3));
})->throws(InsufficientInventoryException::class);
