<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Marketing\Http\Controllers\MarketingController;

Route::prefix('marketing')->group(function() {
    Route::get('/', [MarketingController::class, 'index']);
});


Route::prefix('marketing/coupon')->group(function () {
    Route::get('list', function () {
        return view('modules.marketing.coupon.list');
    })->name('marketing-coupon-list');
});

Route::prefix('marketing/campaign')->group(function () {
    Route::get('list', function () {
        return view('modules.marketing.campaign.list');
    })->name('marketing-campaign-list');
});

Route::prefix('marketing/page-builder')->group(function () {
    Route::get('list', function () {
        return view('modules.marketing.page-builder.list');
    })->name('marketing-page-builder-list');
});

Route::prefix('marketing/banner')->group(function () {
    Route::get('list', function () {
        return view('modules.marketing.banner.list');
    })->name('marketing-banner-list');
});

Route::prefix('marketing/customer-club')->group(function () {
    Route::get('list', function () {
        return view('modules.marketing.customer-club.list');
    })->name('marketing-customer-club-list');
});

Route::prefix('marketing/automation')->group(function () {
    Route::get('list', function () {
        return view('modules.marketing.automation.list');
    })->name('marketing-automation-list');
});

Route::prefix('marketing')->group(function () {
    Route::get('reports', function () {
        return view('modules.marketing.reports');
    })->name('marketing-reports');
    Route::get('setting', function () {
        return view('modules.marketing.setting');
    })->name('marketing-setting');
});

Route::prefix('core')->group(function () {
    Route::get('work-calendar', function () {
        return view('modules.core.work-calendar.list');
    })->name('core.work.calendar');
});


