<?php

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

Route::prefix('salesflow')->group(function () {
    Route::get('baskets', function () {
        return app_view('module.salesflow.baskets.list');
    })->name('salesflow-baskets');
    Route::get('carts', function () {
        return app_view('module.salesflow.carts.list');
    })->name('salesflow-carts');
    Route::get('payments', function () {
        return app_view('module.salesflow.payments.list');
    })->name('salesflow-payments');
    Route::get('reports', function () {
        return app_view('module.salesflow.reports');
    })->name('salesflow-reports');
    Route::get('setting', function () {
        return app_view('module.salesflow.setting');
    })->name('salesflow-setting');
});
