<?php

namespace Webkul\PreOrder\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Event::listen('bagisto.admin.layout.head.before', function ($viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('pre_order::components.style');
        });

        /*
         * The same stylesheet on the storefront, after the theme's own, so the pre-order
         * card can use this package's classes instead of inline styles.
         */
        Event::listen('bagisto.shop.layout.head.after', function ($viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('pre_order::components.style');
        });

        /*
         * Pre-order details on the admin order page. Injected rather than shipped as a copy
         * of the core order view, which is also why the Ship / Refund rules now live on the
         * Order model instead of in Blade.
         */
        Event::listen('bagisto.admin.sales.order.list.after', function ($viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('pre_order::admin.sales.orders.preorder-information');
        });

        /*
         * Config is read when the event fires rather than here, so that boot does not hit
         * the database on every request, the provider survives a fresh install before
         * core_config exists, and toggling a setting takes effect without a cache clear.
         */
        Event::listen('bagisto.shop.products.short_description.before', function ($viewRenderEventManager) {
            if (! core()->getConfigData('pre-order.settings.general.enable_pre_order')) {
                return;
            }

            $viewRenderEventManager->addTemplate('pre_order::shop.default.products.preorder-info');
        });

        /*
         * Move pending pre-orders to processing once the product is back in stock.
         */
        /*
         * Tell the customer, on the cart and checkout pages, that the order carries a
         * pre-order -- core's cart payload has no flag for it, and the notice is built from
         * the cart server side so no API override is needed.
         */
        Event::listen('bagisto.shop.checkout.cart.item.listing.before', function ($viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('pre_order::shop.default.checkout.preorder-notice');
        });

        Event::listen('bagisto.shop.checkout.onepage.breadcrumbs.after', function ($viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('pre_order::shop.default.checkout.preorder-notice');
        });

        Event::listen('catalog.product.update.after', 'Webkul\PreOrder\Listeners\Order@stockArrived');

        /*
         * In stock notify Customers.
         */
        Event::listen('catalog.product.update.after', 'Webkul\PreOrder\Listeners\Order@stockNotifyCustomer');

        Event::listen('checkout.cart.add.before', 'Webkul\PreOrder\Listeners\Cart@cartItemAddBefore');

        Event::listen('checkout.cart.update.before', 'Webkul\PreOrder\Listeners\Cart@cartItemUpdateBefore');

        Event::listen('checkout.cart.add.after', 'Webkul\PreOrder\Listeners\Cart@cartItemAddAfter');

        Event::listen('checkout.order.save.after', 'Webkul\PreOrder\Listeners\Order@afterPlaceOrder');

        Event::listen('sales.invoice.save.after', 'Webkul\PreOrder\Listeners\Invoice@afterInvoice');

        Event::listen('sales.order.cancel.after', 'Webkul\PreOrder\Listeners\Order@afterCancelOrder');
    }
}
