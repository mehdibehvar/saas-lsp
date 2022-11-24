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

Route::prefix('marketing')->group(function() {
    Route::get('/', 'MarketingController@index');
});


Route::prefix('marketing')->group(function () {
    Route::get('coupons', function () {
        return app_view('module.marketing.coupons.list');
    })->name('marketing-coupons');
    Route::get('campaign', function () {
        return app_view('module.marketing.campaign.list');
    })->name('marketing-campaign');
    Route::get('page-builder', function () {
        return app_view('module.marketing.page-builder.list');
    })->name('marketing-page-builder');
    Route::get('banners', function () {
        return app_view('module.marketing.banners.list');
    })->name('marketing-banners');
    Route::get('customer-club', function () {
        return app_view('module.marketing.customer-club.list');
    })->name('marketing-customer-club');
    Route::get('automation', function () {
        return app_view('module.marketing.automation.list');
    })->name('marketing-automation');
    Route::get('message-sender', function () {
        return app_view('module.marketing.message-sender.list');
    })->name('marketing-message-sender');

    Route::get('reports', function () {
        return app_view('module.marketing.reports');
    })->name('marketing-reports');
    Route::get('setting', function () {
        return app_view('module.marketing.setting');
    })->name('marketing-setting');
});
