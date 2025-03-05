<?php

declare(strict_types=1);

use App\Modules\Marketing\BannerPosition\Http\Controllers\BannerPositionSlidesController;
use Illuminate\Support\Facades\Route;

Route::prefix('marketing/banner-position')->name('marketing.banner-position.')->group(function () {
    Route::prefix('slide')->name('slide.')->group(function () {
        Route::post('save', [BannerPositionSlidesController::class, 'save'])->name('save');
        Route::post('updateOrder', [BannerPositionSlidesController::class, 'updateOrder'])->name('update-order');
        Route::post('{bannerPositionSlide}/delete', [BannerPositionSlidesController::class, 'delete'])->name('delete');
    });
});
