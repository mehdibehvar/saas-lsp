<?php

<<<<<<< HEAD
use Illuminate\Support\Facades\Route;
=======
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::prefix('salesflow')->group(function() {
    Route::get('/', 'SalesFlowController@index');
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
>>>>>>> develop
