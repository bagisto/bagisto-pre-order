<?php

use Webkul\Admin\Tests\Concerns\AdminTestBench;
use Webkul\Attribute\Models\Attribute;
use Webkul\Customer\Models\Customer;
use Webkul\Faker\Helpers\Product as ProductFaker;
use Webkul\PreOrder\Tests\PreOrderTestCase;
use Webkul\Sales\Tests\Concerns\OrderTestBench;
use Webkul\Shop\Tests\Concerns\AuthHelpers;

uses(PreOrderTestCase::class, AdminTestBench::class, AuthHelpers::class, OrderTestBench::class);

// ============================================================================
// Storefront
// ============================================================================

it('renders the product page with the pre-order button for an out of stock product', function () {
    $this->enablePreOrdering();

    $product = (new ProductFaker)->getSimpleProductFactory()->create();

    $attribute = Attribute::where('code', 'allow_preorder')->firstOrFail();

    $product->attribute_values()->updateOrCreate(
        ['attribute_id' => $attribute->id, 'channel' => core()->getCurrentChannel()->code],
        [
            'boolean_value' => 1,
            'locale' => null,
            'unique_id' => implode('|', [core()->getCurrentChannel()->code, $product->id, $attribute->id]),
        ],
    );

    $product->inventory_indices()->update(['qty' => 0]);

    $this->get(route('shop.product_or_category.index', $product->url_key))
        ->assertOk()
        ->assertSeeText(trans('pre_order::app.shop.products.preorder'));
});

it('renders the product page with the add to cart button for an in stock product', function () {
    $this->enablePreOrdering();

    $product = (new ProductFaker)->getSimpleProductFactory()->create();

    $this->get(route('shop.product_or_category.index', $product->url_key))
        ->assertOk()
        ->assertSeeText(trans('shop::app.products.view.add-to-cart'));
});

it('lists products through the pre-order aware card resource', function () {
    $this->enablePreOrdering();

    $product = (new ProductFaker)->getSimpleProductFactory()->create();

    $records = $this->getJson(route('shop.api.products.index', ['sort' => 'created_at-desc', 'limit' => 50]))
        ->assertOk()
        ->json('data');

    $record = collect($records)->firstWhere('id', $product->id);

    expect($record)->not->toBeNull()
        ->and($record)->toHaveKeys(['allow_preorder', 'quantity']);
});

it('renders the customer order page', function () {
    $this->enablePreOrdering();

    $customer = Customer::factory()->create();

    $order = $this->createOrder(customer: $customer);

    $this->loginAsCustomer($customer);

    $this->get(route('shop.customers.account.orders.view', $order->id))
        ->assertOk()
        ->assertSeeText($order->increment_id);
});

it('renders the customer wishlist page', function () {
    $this->enablePreOrdering();

    $this->loginAsCustomer();

    $this->get(route('shop.customers.account.wishlist.index'))
        ->assertOk();
});

// ============================================================================
// Admin
// ============================================================================

it('renders the admin pre-orders page', function () {
    $this->loginAsAdmin();

    $this->get(route('admin.pre_order.pre_orders.index'))
        ->assertOk()
        ->assertSeeText(trans('pre_order::app.admin.pre-orders.title'));
});

it('returns the admin pre-orders datagrid', function () {
    $this->loginAsAdmin();

    $this->getJson(route('admin.pre_order.pre_orders.index'), ['X-Requested-With' => 'XMLHttpRequest'])
        ->assertOk()
        ->assertJsonStructure(['records', 'meta']);
});
