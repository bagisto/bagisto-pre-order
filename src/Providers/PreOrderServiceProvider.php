<?php

namespace Webkul\PreOrder\Providers;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Webkul\Admin\Http\Controllers\Catalog\ProductController;
use Webkul\CartRule\Helpers\CartRule;
use Webkul\PreOrder\Cart;
use Webkul\PreOrder\Console\Commands\CancelUnpaidPreOrders;
use Webkul\PreOrder\Console\Commands\InstallPreOrder;
use Webkul\PreOrder\Console\Commands\LangSorting;
use Webkul\PreOrder\Console\Commands\SendPreOrderReminders;
use Webkul\Product\Helpers\ConfigurableOption;
use Webkul\Product\Helpers\Indexers\Price\Configurable as ConfigurablePriceIndexer;
use Webkul\Product\Type\Configurable;
use Webkul\Product\Type\Simple;
use Webkul\Sales\Repositories\OrderItemRepository;
use Webkul\Shop\Http\Controllers\API\OnepageController;
use Webkul\Shop\Http\Controllers\API\WishlistController;

class PreOrderServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Route::middleware('web')->group(__DIR__.'/../Routes/web.php');

        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        $this->loadTranslationsFrom(__DIR__.'/../Resources/lang', 'pre_order');

        $this->manageViews();

        $this->app->register(EventServiceProvider::class);

        $this->app->register(ModuleServiceProvider::class);

        $this->manageBindings();

        $this->managePublishable();

        $this->manageConfig();

        $this->manageSchedule();
    }

    /**
     * Remind customers about unpaid pre-order balances once a day.
     */
    protected function manageSchedule(): void
    {
        $this->callAfterResolving(Schedule::class, function (Schedule $schedule) {
            $schedule->command('pre-order:send-reminders')->dailyAt('09:00');

            $schedule->command('pre-order:cancel-unpaid')->dailyAt('09:30');
        });
    }

    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/system.php',
            'core'
        );

        $this->registerFacades();

        $this->registerCommands();
    }

    /**
     * Register the console commands of this package.
     */
    protected function registerCommands(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                CancelUnpaidPreOrders::class,
                InstallPreOrder::class,
                LangSorting::class,
                SendPreOrderReminders::class,
            ]);
        }
    }

    /**
     * Register Bouncer as a singleton.
     */
    protected function registerFacades(): void
    {
        $this->app->bind('cart', Cart::class);

        /**
         * The Cart facade and cart() helper resolve Webkul\Checkout\Cart::class, so the
         * override must be bound against that concrete class (not just the "cart" alias)
         * for it to actually take effect.
         */
        $this->app->bind(\Webkul\Checkout\Cart::class, Cart::class);
    }

    /**
     * Publish the assets.
     */
    protected function managePublishable(): void
    {
        $this->publishes([
            __DIR__.'/../../publishable' => public_path('themes/preorder/'),
        ], 'public');
    }

    /**
     * Register the package views, including the storefront/admin overrides.
     *
     * The overridden core views are served from inside this package by prepending the
     * package paths to the `shop` and `admin` view namespaces, instead of publishing
     * copies into resource_path(). Publishing would place module files outside the
     * package, where a core update silently overwrites them and where they are invisible
     * to the module's own version control.
     */
    protected function manageViews(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'pre_order');

        $this->app['view']->prependNamespace('shop', __DIR__.'/../Resources/views/shop/default');

        $this->app['view']->prependNamespace('admin', __DIR__.'/../Resources/views/admin');

        $this->overrideAnonymousComponents();
    }

    /**
     * Give this package's copies of the `x-shop::` anonymous components priority.
     *
     * Blade resolves `<x-shop::products.card>` through the hashed namespace registered by
     * Blade::anonymousComponentPath(), and registering the same prefix again only appends
     * the path, so the core component would keep winning. The hash is read back from the
     * compiler rather than recomputed, so the lookup follows Blade instead of guessing.
     *
     * Deferred to `booted()` because this package boots before the shop package: reading
     * the paths during boot finds no `shop` prefix yet, and the override silently does
     * nothing.
     */
    protected function overrideAnonymousComponents(): void
    {
        $this->app->booted(function () {
            $shopComponentPath = collect(Blade::getAnonymousComponentPaths())
                ->firstWhere('prefix', 'shop');

            if (! $shopComponentPath) {
                return;
            }

            $this->app['view']->prependNamespace(
                $shopComponentPath['prefixHash'],
                __DIR__.'/../Resources/views/shop/default/components'
            );
        });
    }

    /**
     * Manage the bindings.
     */
    protected function manageBindings(): void
    {
        $this->app->bind(
            CartRule::class,
            \Webkul\PreOrder\Helpers\CartRule::class
        );

        $this->app->bind(
            ConfigurableOption::class,
            \Webkul\PreOrder\Helpers\ConfigurableOption::class
        );

        $this->app->bind(
            Configurable::class,
            \Webkul\PreOrder\Type\Configurable::class
        );

        $this->app->bind(
            Simple::class,
            \Webkul\PreOrder\Type\Simple::class
        );

        /**
         * Keeps a pre-orderable configurable priced. Core's indexer reads only saleable
         * variants, and a configurable is pre-orderable precisely when none of them is.
         */
        $this->app->bind(
            ConfigurablePriceIndexer::class,
            \Webkul\PreOrder\Helpers\Indexers\Price\Configurable::class
        );

        $this->app->bind(
            OrderItemRepository::class,
            \Webkul\PreOrder\Repositories\OrderItemRepository::class
        );

        $this->app->bind(
            ProductController::class,
            \Webkul\PreOrder\Http\Controllers\Admin\Catalog\ProductController::class
        );

        $this->app->bind(
            OnepageController::class,
            \Webkul\PreOrder\Http\Controllers\Shop\OnepageController::class
        );

        $this->app->bind(
            \Webkul\Shop\Http\Controllers\API\ProductController::class,
            \Webkul\PreOrder\Http\Controllers\Shop\ProductController::class
        );

        $this->app->bind(
            WishlistController::class,
            \Webkul\PreOrder\Http\Controllers\Shop\WishlistController::class
        );
    }

    /**
     * Manage the config files.
     */
    protected function manageConfig(): void
    {
        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/acl.php',
            'acl'
        );

        if ($this->isPreOrderEnabled()) {
            $this->mergeConfigFrom(
                dirname(__DIR__).'/Config/admin-menu.php',
                'menu.admin'
            );
        }

        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/bagisto-vite.php',
            'bagisto-vite.viters'
        );
    }

    /**
     * Whether pre-ordering is switched on, read only once the store is installed.
     *
     * The admin menu is merged during boot, so a missing core_config or database reads as off.
     */
    protected function isPreOrderEnabled(): bool
    {
        if (! file_exists(storage_path('installed'))) {
            return false;
        }

        try {
            return (bool) core()->getConfigData('pre-order.settings.general.enable_pre_order');
        } catch (\Throwable $e) {
            return false;
        }
    }
}
