<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Marketing\Seo\Http\Controllers\SeoController;

Route::prefix('marketing/seo')->name('marketing.seo.')->group(function () {
    Route::get('add', [SeoController::class, 'add'])->name('add');
    Route::post('create', [SeoController::class, 'create'])->name('create');
    Route::get('dashboard', [SeoController::class, 'dashboard'])->name('dashboard');
    Route::get('cache-setting', [SeoController::class, 'cacheSetting'])->name('cache.setting');
});
