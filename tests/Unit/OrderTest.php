<?php

use Illuminate\Support\Str;
use Webkul\Faker\Helpers\Product as ProductFaker;
use Webkul\PreOrder\Models\Order;
use Webkul\PreOrder\Models\PreOrderItem;
use Webkul\PreOrder\Tests\PreOrderTestCase;
use Webkul\Sales\Models\OrderItem;
use Webkul\Sales\Models\OrderProxy;

uses(PreOrderTestCase::class);

function orderWithItem(): Order
{
    /**
     * The factory belongs to the core model, so the row is re-read through the package's
     * model -- which is what the sales order contract resolves to at runtime.
     */
    $order = Webkul\Sales\Models\Order::factory()->create();

    $product = (new ProductFaker)->getSimpleProductFactory()->create();

    OrderItem::factory()->create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'type' => $product->type,
        'sku' => $product->sku,
        'name' => $product->name,
        'qty_ordered' => 1,
        'qty_invoiced' => 1,
    ]);

    return Order::findOrFail($order->id);
}

function attachPreOrderItem(Order $order): PreOrderItem
{
    return PreOrderItem::create([
        'preorder_type' => PreOrderItem::TYPE_PARTIAL,
        'preorder_percent' => 25,
        'status' => PreOrderItem::STATUS_PENDING,
        'paid_amount' => 10,
        'base_paid_amount' => 10,
        'base_remaining_amount' => 30,
        'order_id' => $order->id,
        'order_item_id' => $order->items->first()->id,
        'token' => Str::random(32),
    ]);
}

it('cannot ship an order that carries a pre-order', function () {
    $order = orderWithItem();

    attachPreOrderItem($order);

    expect($order->refresh()->canShip())->toBeFalse();
});

it('cannot refund an order that carries a pre-order', function () {
    $order = orderWithItem();

    attachPreOrderItem($order);

    expect($order->refresh()->canRefund())->toBeFalse();
});

it('leaves an ordinary order to the core rules', function () {
    $order = orderWithItem();

    $core = Webkul\Sales\Models\Order::find($order->id);

    expect($order->hasPreOrderItems())->toBeFalse()
        ->and($order->canShip())->toBe($core->canShip())
        ->and($order->canRefund())->toBe($core->canRefund());
});

it('resolves the sales order contract to the pre-order model', function () {
    expect(OrderProxy::modelClass())->toBe(Order::class);
});

it('ships an order once its pre-order has been paid in full', function () {
    $order = orderWithItem();

    $preOrderItem = attachPreOrderItem($order);

    expect($order->refresh()->canShip())->toBeFalse();

    /**
     * Settling the balance is the whole point of a pre-order. Blocking on the mere existence
     * of a pre-order row meant a fully paid one could never be shipped at all.
     */
    $preOrderItem->update(['status' => PreOrderItem::STATUS_COMPLETED]);

    $order = Order::findOrFail($order->id);

    expect($order->hasPreOrderItems())->toBeTrue()
        ->and($order->hasOutstandingPreOrderItems())->toBeFalse()
        ->and($order->canShip())->toBeTrue()
        ->and($order->canRefund())->toBeTrue();
});

it('releases a cancelled pre-order as well', function () {
    $order = orderWithItem();

    $preOrderItem = attachPreOrderItem($order);

    $preOrderItem->update(['status' => PreOrderItem::STATUS_CANCELED]);

    $order = Order::findOrFail($order->id);

    expect($order->hasOutstandingPreOrderItems())->toBeFalse()
        ->and($order->canShip())->toBeTrue();
});

it('still blocks while one pre-order of several is outstanding', function () {
    $order = orderWithItem();

    $paid = attachPreOrderItem($order);
    $paid->update(['status' => PreOrderItem::STATUS_COMPLETED]);

    attachPreOrderItem($order);

    expect(Order::findOrFail($order->id)->canShip())->toBeFalse();
});

it('does not ship the order that merely paid a balance', function () {
    $reservation = orderWithItem();

    $preOrderItem = attachPreOrderItem($reservation);

    $settlement = orderWithItem();

    $preOrderItem->update([
        'status' => PreOrderItem::STATUS_COMPLETED,
        'payment_order_item_id' => $settlement->items->first()->id,
    ]);

    $settlement = Order::findOrFail($settlement->id);

    /**
     * The balance order repeats the reserved item only so the customer can pay for it. The
     * goods leave against the reservation, so offering Ship here would ship it twice.
     */
    expect($settlement->settled_pre_order_items)->toHaveCount(1)
        ->and($settlement->canShip())->toBeFalse();

    expect(Order::findOrFail($reservation->id)->canShip())->toBeTrue();
});

it('links a balance order back to the reservation it settled', function () {
    $reservation = orderWithItem();

    $preOrderItem = attachPreOrderItem($reservation);

    $settlement = orderWithItem();

    $preOrderItem->update(['payment_order_item_id' => $settlement->items->first()->id]);

    expect(Order::findOrFail($settlement->id)->settled_pre_order_items->first()->order_id)
        ->toBe($reservation->id);
});
