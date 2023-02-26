<?php

use Illuminate\Support\Facades\Route;
use App\Modules\SalesFlow\Http\Controllers\SalesFlowController;


Route::prefix('salesflow')->group(function () {
    Route::get('/', [SalesFlowController::class, 'index']);
});

Route::prefix('salesflow/basket')->group(function () {
    Route::get('list', function () {
        return app_view('module.salesflow.basket.list');
    })->name('salesflow-basket-list');
});

Route::prefix('salesflow/cart')->group(function () {
    Route::get('list', function () {
        return app_view('module.salesflow.cart.list');
    })->name('salesflow-cart-list');
});

Route::prefix('salesflow/payment')->group(function () {
    Route::get('list', function () {
        return app_view('module.salesflow.payment.list');
    })->name('salesflow-payment-list');
});

Route::prefix('salesflow')->group(function () {
    Route::get('reports', function () {
        return app_view('module.salesflow.reports');
    })->name('salesflow-reports');
    Route::get('setting', function () {
        return app_view('module.salesflow.setting');
    })->name('salesflow-setting');
});
