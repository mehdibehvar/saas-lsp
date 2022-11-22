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

Route::prefix('lms')->group(function() {
    Route::get('/', 'LMSController@index');
});

Route::prefix('lms')->group(function () {
    Route::prefix('product')->group(function () {
        Route::get('list', function () {
            return app_view('module.lms.product.list');
        })->name('lms-product-list');
        Route::get('list/add', function () {
            return app_view('module.lms.product.form-add');
        })->name('lms-product-add');
        Route::get('list/{id}/edit', function () {
            return app_view('module.lms.product.form-edit');
        })->name('lms-product-edit');
    });
    Route::get('reports', function () {
        return app_view('module.lms.reports');
    })->name('lms-reports');
    Route::get('setting', function () {
        return app_view('module.lms.setting');
    })->name('lms-setting');
});
