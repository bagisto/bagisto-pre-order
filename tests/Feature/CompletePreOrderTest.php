<?php

use Illuminate\Support\Str;
use Webkul\Faker\Helpers\Product as ProductFaker;
use Webkul\PreOrder\Models\PreOrderItem;
use Webkul\PreOrder\Tests\PreOrderTestCase;
use Webkul\Sales\Models\Order;
use Webkul\Sales\Models\OrderItem;

uses(PreOrderTestCase::class);

/**
 * An invoiced pre-order whose product is back in stock -- the state in which the storefront
 * offers the "Complete Preorder" button.
 */
function completablePreOrder(array $productAttributes = []): PreOrderItem
{
    $order = Order::factory()->create();

    $product = (new ProductFaker(['attributes' => $productAttributes]))
        ->getSimpleProductFactory()
        ->create();

    $item = OrderItem::factory()->create([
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
        'preorder_percent' => 50,
        'status' => PreOrderItem::STATUS_PROCESSING,
        'paid_amount' => 25,
        'base_paid_amount' => 25,
        'base_remaining_amount' => 25,
        'order_id' => $order->id,
        'order_item_id' => $item->id,
        'token' => Str::random(32),
    ]);
}

it('puts the balance in the cart and sends the customer to the checkout', function () {
    $this->enablePreOrdering();

    $preOrderItem = completablePreOrder();

    $response = $this->get('complete-preorder/'.$preOrderItem->token);

    $response->assertRedirect(route('shop.checkout.onepage.index'));

    $balanceItem = cart()->getCart()?->items
        ->first(fn ($item) => ! empty($item->additional['pre_order_payment']));

    expect($balanceItem)->not->toBeNull()
        ->and((float) $balanceItem->custom_price)->toBe(25.0);
});

it('does not strand the customer on an empty checkout when the item cannot be added', function () {
    $this->enablePreOrdering();

    $preOrderItem = completablePreOrder();

    /**
     * A disabled product is dropped again by `validateItems()` right after it is added, which
     * used to leave the customer at a checkout with nothing in it and no message.
     */
    $product = $preOrderItem->order_item->product;
    $product->attribute_values()
        ->where('attribute_id', $product->attribute_family->custom_attributes->firstWhere('code', 'status')->id)
        ->update(['boolean_value' => 0]);

    $response = $this->get('complete-preorder/'.$preOrderItem->token);

    $response->assertSessionHas('error');

    expect($response->headers->get('location'))->not->toContain('checkout/onepage');
});

it('rejects an unknown token', function () {
    $this->enablePreOrdering();

    $this->get('complete-preorder/'.Str::random(32))->assertNotFound();
});

it('refuses a balance that has already been paid', function () {
    $this->enablePreOrdering();

    $preOrderItem = completablePreOrder();

    $preOrderItem->update(['payment_order_item_id' => $preOrderItem->order_item_id]);

    $this->get('complete-preorder/'.$preOrderItem->token)
        ->assertSessionHas('error');
});
