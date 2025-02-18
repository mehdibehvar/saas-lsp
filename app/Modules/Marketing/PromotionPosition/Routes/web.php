<?php

use App\Modules\Marketing\PromotionPosition\Http\Controllers\BannerPositionSlidesController;
use App\Modules\Marketing\PromotionPosition\Http\Controllers\BannerPositionController;
use Illuminate\Support\Facades\Route;


Route::prefix('marketing/promotion-position')->name('marketing.promotion-position.')->group(function () {
    Route::post('save', [BannerPositionController::class, 'save'])->name('save');
    Route::post('{promotionPosition}/delete', [BannerPositionController::class, 'delete'])->name('delete');

    Route::prefix('{promotionPosition}/banner')->name('banner.')->group(function () {
//        Route::get('list', [BannerPositionSlidesController::class, 'list'])->name('list');
        Route::post('save', [BannerPositionSlidesController::class, 'save'])->name('save');
        Route::post('{bannerContent}/delete', [BannerPositionSlidesController::class, 'delete'])->name('delete');
    });
});
