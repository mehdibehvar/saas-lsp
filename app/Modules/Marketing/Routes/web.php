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


Route::prefix('marketing/coupon')->group(function () {
    Route::get('list', function () {
        return app_view('module.marketing.coupon.list');
    })->name('marketing-coupon-list');
});

Route::prefix('marketing/campaign')->group(function () {
    Route::get('list', function () {
        return app_view('module.marketing.campaign.list');
    })->name('marketing-campaign-list');
});

Route::prefix('marketing/page-builder')->group(function () {
    Route::get('list', function () {
        return app_view('module.marketing.page-builder.list');
    })->name('marketing-page-builder-list');
});

Route::prefix('marketing/banner')->group(function () {
    Route::get('list', function () {
        return app_view('module.marketing.banner.list');
    })->name('marketing-banner-list');
});

Route::prefix('marketing/customer-club')->group(function () {
    Route::get('list', function () {
        return app_view('module.marketing.customer-club.list');
    })->name('marketing-customer-club-list');
});

Route::prefix('marketing/automation')->group(function () {
    Route::get('list', function () {
        return app_view('module.marketing.automation.list');
    })->name('marketing-automation-list');
});

Route::prefix('marketing/message-sender')->group(function () {
    Route::get('list', function () {
        return app_view('module.marketing.message-sender.list');
    })->name('marketing-message-sender-list');
});

Route::prefix('marketing')->group(function () {
    Route::get('reports', function () {
        return app_view('module.marketing.reports');
    })->name('marketing-reports');
    Route::get('setting', function () {
        return app_view('module.marketing.setting');
    })->name('marketing-setting');
});
