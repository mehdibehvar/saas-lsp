<?php

use App\Modules\Marketing\PromotionPosition\Http\Controllers\BannerPositionSlidesController;
use App\Modules\Marketing\PromotionPosition\Http\Controllers\BannerPositionController;
use Illuminate\Support\Facades\Route;


Route::prefix('marketing/banner-position')->name('marketing.banner-position.')->group(function () {
    Route::post('save', [BannerPositionController::class, 'save'])->name('save');
    Route::post('{bannerPosition}/delete', [BannerPositionController::class, 'delete'])->name('delete');

    Route::prefix('{bannerPosition}/banner')->name('banner.')->group(function () {
        Route::post('save', [BannerPositionSlidesController::class, 'save'])->name('save');
        Route::post('{bannerPositionSlide}/delete', [BannerPositionSlidesController::class, 'delete'])->name('delete');
    });
});
