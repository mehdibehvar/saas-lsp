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

Route::prefix('accounting')->group(function() {
    Route::get('/', 'AccountingController@index');
});

Route::prefix('accounting')->group(function () {
    Route::get('staff-salaries', function () {
        return app_view('module.accounting.staff-salaries.list');
    })->name('accounting-staff-salaries');
    Route::get('transactions', function () {
        return app_view('module.accounting.transactions.list');
    })->name('accounting-transactions');
    Route::get('reports', function () {
        return app_view('module.accounting.reports');
    })->name('accounting-reports');
    Route::get('setting', function () {
        return app_view('module.accounting.setting');
    })->name('accounting-setting');
});
