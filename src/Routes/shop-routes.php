<?php

use Illuminate\Support\Facades\Route;
use Webkul\Core\Http\Middleware\PreventRequestsDuringMaintenance;
use Webkul\PreOrder\Http\Controllers\Shop\PreOrderController;

Route::group(['middleware' => ['shop', PreventRequestsDuringMaintenance::class]], function () {
    Route::controller(PreOrderController::class)->group(function () {
        Route::get('complete-preorder/{token}', 'complete')->name('shop.pre_order.complete');
    });
});
