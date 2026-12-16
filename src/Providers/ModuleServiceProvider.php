<?php

namespace Webkul\PreOrder\Providers;

use Konekt\Concord\BaseModuleServiceProvider;
use Webkul\PreOrder\Models\Order;
use Webkul\PreOrder\Models\PreOrderItem;
use Webkul\PreOrder\Models\Product;
use Webkul\Product\Contracts\Product as ProductContract;
use Webkul\Sales\Contracts\Order as OrderContract;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        PreOrderItem::class,
    ];

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        parent::boot();

        /**
         * Registered against the sales contract rather than through `$models`, which maps a
         * model to a contract of the same namespace. Pointing the contract at the pre-order
         * aware subclass is what lets every caller of `canShip()` / `canRefund()` honour the
         * pre-order rules -- the admin order page, the datagrid actions and the API alike --
         * instead of a copy of the admin order view enforcing them on one page.
         */
        $this->app->concord->registerModel(OrderContract::class, Order::class);

        /**
         * Keeps the pre-order attributes out of the product form when they do not apply,
         * which used to be a copy of the admin product-edit view.
         */
        $this->app->concord->registerModel(ProductContract::class, Product::class);
    }
}
