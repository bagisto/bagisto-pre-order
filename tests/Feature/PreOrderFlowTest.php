<?php

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Webkul\Attribute\Models\Attribute;
use Webkul\CartRule\Models\CartRule;
use Webkul\Checkout\Facades\Cart;
use Webkul\Customer\Models\CustomerGroup;
use Webkul\Faker\Helpers\Product as ProductFaker;
use Webkul\PreOrder\Listeners\Cart as CartListener;
use Webkul\PreOrder\Listeners\Order as OrderListener;
use Webkul\PreOrder\Mail\ProductInStockNotification;
use Webkul\PreOrder\Models\PreOrderItem;
use Webkul\PreOrder\Repositories\PreOrderItemRepository;
use Webkul\PreOrder\Tests\PreOrderTestCase;
use Webkul\Product\Repositories\ProductRepository;
use Webkul\Sales\Models\Invoice;
use Webkul\Sales\Models\InvoiceItem;
use Webkul\Sales\Models\Order;
use Webkul\Sales\Models\OrderItem;

uses(PreOrderTestCase::class);

function preOrderFor(OrderItem $item, array $attributes = []): PreOrderItem
{
    return PreOrderItem::create(array_merge([
        'preorder_type' => PreOrderItem::TYPE_PARTIAL,
        'preorder_percent' => 50,
        'status' => PreOrderItem::STATUS_PENDING,
        'paid_amount' => 25,
        'base_paid_amount' => 25,
        'base_remaining_amount' => 25,
        'order_id' => $item->order_id,
        'order_item_id' => $item->id,
        'token' => Str::random(32),
    ], $attributes));
}

/**
 * Flag a product as pre-orderable the way the admin form does, so the value survives a
 * reload of the product from the database.
 */
function allowPreOrderOn($product): void
{
    $attribute = Attribute::where('code', 'allow_preorder')->firstOrFail();

    $product->attribute_values()->updateOrCreate(
        ['attribute_id' => $attribute->id, 'channel' => core()->getCurrentChannel()->code],
        [
            'boolean_value' => 1,
            'locale' => null,
            'unique_id' => implode('|', [core()->getCurrentChannel()->code, $product->id, $attribute->id]),
        ],
    );

    $product->load('attribute_values');
}

it('cancels the pre-order even when the product no longer allows pre-ordering', function () {
    $order = Order::factory()->create();

    $product = (new ProductFaker)->getSimpleProductFactory()->create();

    $item = OrderItem::factory()->create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'type' => $product->type,
        'sku' => $product->sku,
        'name' => $product->name,
        'qty_ordered' => 1,
    ]);

    $preOrderItem = preOrderFor($item);

    /* The merchant switched the flag off after the order was placed. */
    expect($product->allow_preorder)->toBeFalsy();

    app(OrderListener::class)->afterCancelOrder($order->refresh());

    expect($preOrderItem->refresh()->status)->toBe(PreOrderItem::STATUS_CANCELED);
});

it('finds a configurable pre-order from the variant that holds the stock', function () {
    $order = Order::factory()->create();

    $parent = (new ProductFaker)->getConfigurableProductFactory()->create();

    $variant = $parent->variants->first();

    $item = OrderItem::factory()->create([
        'order_id' => $order->id,
        'product_id' => $parent->id,
        'type' => 'configurable',
        'sku' => $parent->sku,
        'name' => $parent->name,
        'qty_ordered' => 1,
    ]);

    OrderItem::factory()->create([
        'order_id' => $order->id,
        'parent_id' => $item->id,
        'product_id' => $variant->id,
        'type' => 'simple',
        'sku' => $variant->sku,
        'name' => $variant->name,
        'qty_ordered' => 1,
    ]);

    preOrderFor($item);

    $repository = app(PreOrderItemRepository::class);

    /**
     * The admin's inventory screen saves the variant, so the restock event carries it rather
     * than the parent the pre-order was recorded against.
     */
    expect($repository->getPendingItemsByProduct($parent))->toHaveCount(1)
        ->and($repository->getPendingItemsByProduct($variant))->toHaveCount(1);

    /* The in-stock mail waits for the deposit, because its link cannot work before that. */
    expect($repository->getNotifiableItemsByProduct($variant))->toHaveCount(0);

    $item->update(['qty_invoiced' => $item->qty_ordered]);

    expect($repository->getNotifiableItemsByProduct($variant))->toHaveCount(1);
});

it('does not announce stock while the product is still out of stock', function () {
    Mail::fake();

    $this->enablePreOrdering();

    $order = Order::factory()->create();

    $product = (new ProductFaker)->getSimpleProductFactory()->create();

    $product->inventories()->update(['qty' => 0]);
    $product->inventory_indices()->update(['qty' => 0]);

    $item = OrderItem::factory()->create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'type' => $product->type,
        'sku' => $product->sku,
        'name' => $product->name,
        'qty_ordered' => 1,
    ]);

    $preOrderItem = preOrderFor($item);

    $invoice = Invoice::factory()->create(['order_id' => $order->id]);

    InvoiceItem::factory()->create([
        'invoice_id' => $invoice->id,
        'order_item_id' => $item->id,
        'product_id' => $product->id,
        'name' => $product->name,
        'sku' => $product->sku,
        'qty' => 1,
    ]);

    app(Webkul\PreOrder\Listeners\Invoice::class)->afterInvoice($invoice->refresh());

    Mail::assertNothingSent();

    expect($preOrderItem->refresh()->status)->toBe(PreOrderItem::STATUS_PROCESSING)
        ->and((bool) $preOrderItem->email_sent)->toBeFalse();
});

it('keeps a balance payment out of a cart that holds anything else', function () {
    $this->enablePreOrdering();

    $product = (new ProductFaker)->getSimpleProductFactory()->create();

    Cart::addProduct($product, ['quantity' => 1, 'product_id' => $product->id]);

    expect(Cart::getCart()->items)->toHaveCount(1);

    $listener = app(CartListener::class);

    request()->replace(['pre_order_payment' => true, 'order_item_id' => 1, 'quantity' => 1]);

    expect(fn () => $listener->cartItemAddBefore($product->id))
        ->toThrow(Exception::class, trans('pre_order::app.shop.checkout.cart.error.preorder-payment'));
});

it('lets the same balance be added again after a double click', function () {
    $this->enablePreOrdering();

    $product = (new ProductFaker)->getSimpleProductFactory()->create();

    Cart::addProduct($product, [
        'quantity' => 1,
        'product_id' => $product->id,
        'pre_order_payment' => true,
        'order_item_id' => 42,
    ]);

    request()->replace(['pre_order_payment' => true, 'order_item_id' => 42, 'quantity' => 1]);

    app(CartListener::class)->cartItemAddBefore($product->id);

    expect(true)->toBeTrue();
});

it('prices only the balance item when a balance is added', function () {
    $this->enablePreOrdering();

    $order = Order::factory()->create();

    $product = (new ProductFaker)->getSimpleProductFactory()->create();

    $item = OrderItem::factory()->create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'type' => $product->type,
        'sku' => $product->sku,
        'name' => $product->name,
        'qty_ordered' => 1,
    ]);

    preOrderFor($item, ['base_remaining_amount' => 7]);

    $other = (new ProductFaker)->getSimpleProductFactory()->create();

    Cart::addProduct($other, ['quantity' => 1, 'product_id' => $other->id]);

    Cart::addProduct($product, [
        'quantity' => 1,
        'product_id' => $product->id,
        'pre_order_payment' => true,
        'order_item_id' => $item->id,
    ]);

    request()->merge(['order_item_id' => $item->id]);

    app(CartListener::class)->cartItemAddAfter(Cart::getCart());

    $cart = Cart::getCart()->refresh();

    $balance = $cart->items->first(fn ($cartItem) => ! empty($cartItem->additional['pre_order_payment']));
    $ordinary = $cart->items->first(fn ($cartItem) => empty($cartItem->additional['pre_order_payment']));

    expect((float) $balance->custom_price)->toBe(7.0)
        ->and($ordinary->custom_price)->toBeNull();
});

it('keeps the auto-cancel deadline independent of the reminder', function () {
    $order = Order::factory()->create();

    $product = (new ProductFaker)->getSimpleProductFactory()->create();

    $item = OrderItem::factory()->create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'type' => $product->type,
        'sku' => $product->sku,
        'name' => $product->name,
        'qty_ordered' => 1,
    ]);

    $preOrderItem = preOrderFor($item, [
        'status' => PreOrderItem::STATUS_PROCESSING,
        'email_sent' => 1,
        'notified_at' => now()->subDays(10),
    ]);

    $repository = app(PreOrderItemRepository::class);

    expect($repository->getCancellableItems(7)->pluck('id'))->toContain($preOrderItem->id);

    /**
     * The daily reminder touches the row. Measuring the window from `updated_at` let that
     * push the deadline forward for ever, so an unpaid balance was never cancelled.
     */
    $preOrderItem->touch();

    expect($repository->getCancellableItems(7)->pluck('id'))->toContain($preOrderItem->id);

    $preOrderItem->update(['notified_at' => now()->subDays(2)]);

    expect($repository->getCancellableItems(7)->pluck('id'))->not->toContain($preOrderItem->id);
});

it('does not wipe a percentage discount on an in-stock product that allows pre-ordering', function () {
    $this->enablePreOrdering();

    $product = (new ProductFaker)->getSimpleProductFactory()->create();

    allowPreOrderOn($product);

    $rule = CartRule::factory()->create([
        'action_type' => 'by_percent',
        'discount_amount' => 10,
        'coupon_type' => 0,
        'status' => 1,
    ]);

    $rule->cart_rule_channels()->sync([core()->getCurrentChannel()->id]);
    $rule->cart_rule_customer_groups()->sync(
        CustomerGroup::pluck('id')->all()
    );

    Cart::addProduct($product, ['quantity' => 1, 'product_id' => $product->id]);

    /* The rules run as part of collecting the totals, which is the real path. */
    Cart::collectTotals();

    $item = Cart::getCart()->refresh()->items->first();

    /**
     * The flag is set but the product is in stock, so nothing priced the item as a
     * pre-order and the discount has to come off its ordinary price.
     */
    expect($item->custom_price)->toBeNull()
        ->and(app(Webkul\CartRule\Helpers\CartRule::class))->toBeInstanceOf(Webkul\PreOrder\Helpers\CartRule::class)
        ->and((float) $item->discount_amount)->toBe(round((float) $item->price * 0.1, 4));
});

it('announces a restock even though the inventory index has not caught up', function () {
    Mail::fake();

    $this->enablePreOrdering();
    $this->setPreOrderConfig('enable_auto_mail', 1);

    $order = Order::factory()->create();

    $product = (new ProductFaker)->getSimpleProductFactory()->create();

    $item = OrderItem::factory()->create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'type' => $product->type,
        'sku' => $product->sku,
        'name' => $product->name,
        'qty_ordered' => 1,
        'qty_invoiced' => 1,
    ]);

    $preOrderItem = preOrderFor($item);

    /**
     * The state a restock really arrives in: the stock is on the product, but the index core
     * reads is rebuilt by a queued job fired from this same event, so it still says zero.
     */
    $product->inventories()->update(['qty' => 40]);
    $product->inventory_indices()->update(['qty' => 0]);

    /* Re-read it the way a request would, so no relation is left cached from before. */
    $product = app(ProductRepository::class)->find($product->id);

    expect($product->getTypeInstance()->totalQuantity())->toBe(0)
        ->and(app(PreOrderItemRepository::class)->getSaleableQuantity($product))->toBe(40.0);

    Event::dispatch('catalog.product.update.after', $product);

    $preOrderItem->refresh();

    expect($preOrderItem->status)->toBe(PreOrderItem::STATUS_PROCESSING)
        ->and((bool) $preOrderItem->email_sent)->toBeTrue()
        ->and($preOrderItem->notified_at)->not->toBeNull();

    Mail::assertSent(ProductInStockNotification::class);
});
