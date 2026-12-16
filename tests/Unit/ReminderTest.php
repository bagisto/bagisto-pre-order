<?php

use Illuminate\Support\Str;
use Webkul\Faker\Helpers\Product as ProductFaker;
use Webkul\PreOrder\Models\PreOrderItem;
use Webkul\PreOrder\Repositories\PreOrderItemRepository;
use Webkul\PreOrder\Tests\PreOrderTestCase;
use Webkul\Sales\Models\Order;
use Webkul\Sales\Models\OrderItem;

uses(PreOrderTestCase::class);

function remindablePreOrder(array $overrides = []): PreOrderItem
{
    $product = (new ProductFaker)->getSimpleProductFactory()->create();

    $order = Order::factory()->create();

    $orderItem = OrderItem::factory()->create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'type' => $product->type,
        'sku' => $product->sku,
        'name' => $product->name,
        'qty_ordered' => 1,
        'qty_invoiced' => 1,
    ]);

    $item = PreOrderItem::create(array_merge([
        'preorder_type' => PreOrderItem::TYPE_PARTIAL,
        'preorder_percent' => 25,
        'status' => PreOrderItem::STATUS_PROCESSING,
        'email_sent' => 1,
        'paid_amount' => 10,
        'base_paid_amount' => 10,
        'base_remaining_amount' => 30,
        'order_id' => $order->id,
        'order_item_id' => $orderItem->id,
        'token' => Str::random(32),
    ], $overrides));

    PreOrderItem::where('id', $item->id)->update(['updated_at' => now()->subDays(10)]);

    return $item->refresh();
}

it('reminds about a pre-order whose item is back in stock', function () {
    $item = remindablePreOrder();

    expect(app(PreOrderItemRepository::class)->getRemindableItems()->pluck('id'))->toContain($item->id);
});

it('does not remind before the in-stock mail has gone out', function () {
    $item = remindablePreOrder(['email_sent' => 0]);

    expect(app(PreOrderItemRepository::class)->getRemindableItems()->pluck('id'))->not->toContain($item->id);
});

it('does not remind once the balance has been paid', function () {
    $item = remindablePreOrder(['base_remaining_amount' => 0]);

    expect(app(PreOrderItemRepository::class)->getRemindableItems()->pluck('id'))->not->toContain($item->id);
});

it('does not remind about a completed pre-order', function () {
    $item = remindablePreOrder(['status' => PreOrderItem::STATUS_COMPLETED]);

    expect(app(PreOrderItemRepository::class)->getRemindableItems()->pluck('id'))->not->toContain($item->id);
});

it('waits the given number of days after the last touch', function () {
    $item = remindablePreOrder();

    PreOrderItem::where('id', $item->id)->update(['updated_at' => now()]);

    expect(app(PreOrderItemRepository::class)->getRemindableItems(3)->pluck('id'))->not->toContain($item->id);
});
