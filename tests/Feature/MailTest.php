<?php

use Illuminate\Support\Str;
use Webkul\Faker\Helpers\Product as ProductFaker;
use Webkul\PreOrder\Mail\PreOrderConfirmation;
use Webkul\PreOrder\Mail\PreOrderPaymentReminder;
use Webkul\PreOrder\Mail\ProductInStockNotification;
use Webkul\PreOrder\Models\PreOrderItem;
use Webkul\PreOrder\Tests\PreOrderTestCase;
use Webkul\Sales\Models\Order;
use Webkul\Sales\Models\OrderItem;

uses(PreOrderTestCase::class);

function mailablePreOrder(): PreOrderItem
{
    $product = (new ProductFaker)->getSimpleProductFactory()->create();

    $order = Order::factory()->create(['is_guest' => 0]);

    $orderItem = OrderItem::factory()->create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'type' => $product->type,
        'sku' => $product->sku,
        'name' => $product->name,
        'qty_ordered' => 1,
        'qty_invoiced' => 1,
    ]);

    return PreOrderItem::create([
        'preorder_type' => PreOrderItem::TYPE_PARTIAL,
        'preorder_percent' => 25,
        'status' => PreOrderItem::STATUS_PENDING,
        'paid_amount' => 10,
        'base_paid_amount' => 10,
        'base_remaining_amount' => 30,
        'order_id' => $order->id,
        'order_item_id' => $orderItem->id,
        'token' => Str::random(32),
    ]);
}

it('renders the confirmation mail with both amounts', function () {
    $html = (new PreOrderConfirmation(mailablePreOrder()))->render();

    expect($html)
        ->toContain(core()->formatBasePrice(10))
        ->toContain(core()->formatBasePrice(30));
});

it('renders the reminder mail with a link to complete the pre-order', function () {
    $item = mailablePreOrder();

    $html = (new PreOrderPaymentReminder($item))->render();

    expect($html)
        ->toContain(core()->formatBasePrice(30))
        ->toContain(route('shop.customers.account.orders.view', ['id' => $item->order_id]));
});

it('links a guest to the tokenised completion route', function () {
    $item = mailablePreOrder();

    $item->order->update(['is_guest' => 1]);

    $html = (new PreOrderPaymentReminder($item->refresh()))->render();

    expect($html)->toContain(route('shop.pre_order.complete', ['token' => $item->token]));
});

/**
 * Guards the escaping bug that `LangSorting` used to introduce: every run of the sorter
 * added a backslash in front of the quotes inside the mail strings, which broke the
 * anchors in the rendered mail.
 */
it('renders mail anchors without escaped quotes', function () {
    $item = mailablePreOrder();

    foreach ([ProductInStockNotification::class, PreOrderConfirmation::class, PreOrderPaymentReminder::class] as $mailable) {
        expect((new $mailable($item))->render())->not->toContain('\"');
    }
});
