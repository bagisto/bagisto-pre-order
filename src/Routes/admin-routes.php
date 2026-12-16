<?php

use Illuminate\Support\Facades\Route;
use Webkul\Core\Http\Middleware\NoCacheMiddleware;
use Webkul\PreOrder\Http\Controllers\Admin\PreOrderController;

/**
 * NoCacheMiddleware matches how core guards its admin routes -- the pre-orders grid lists
 * customer names and emails, which must not stay in the browser cache after logout.
 */
Route::group(['middleware' => ['admin', NoCacheMiddleware::class]], function () {
    Route::controller(PreOrderController::class)->prefix(config('app.admin_url'))->group(function () {
        Route::get('pre-orders', 'index')->name('admin.pre_order.pre_orders.index');

        Route::post('pre-orders/notify-customer', 'notifyCustomer')->name('admin.pre_order.pre_orders.notify_customer');
    });
});
