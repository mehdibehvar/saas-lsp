<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Marketing\Seo\Http\Controllers\SeoController;

Route::prefix('marketing/seo')->name('marketing.seo.')->group(function () {
    Route::get('add', [SeoController::class, 'add'])->name('add');
    Route::post('create', [SeoController::class, 'create'])->name('create');
    Route::get('dashboard', [SeoController::class, 'dashboard'])->name('dashboard');
    Route::get('cache-setting', [SeoController::class, 'cacheSetting'])->name('cache.setting');
    Route::get('static-cache-setting', [SeoController::class, 'staticCacheSetting'])->name('static.cache.setting');
    Route::get('robots-txt', [SeoController::class, 'robotsTxt'])->name('robots-txt');
    Route::get('monitor-404', [SeoController::class, 'monitor404'])->name('monitor-404');
    Route::get('general', [SeoController::class, 'general'])->name('general');
});
