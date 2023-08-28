<?php

use App\Modules\Marketing\Banner\Http\Controllers\BannerController;
use App\Modules\Marketing\PromotionPosition\Enums\PromotionPositionContainer;
use App\Modules\Marketing\PromotionPosition\Http\Controllers\BannerContentController;
use App\Modules\Marketing\PromotionPosition\Http\Controllers\PromotionPositionController;
use Illuminate\Support\Facades\Route;


Route::prefix('marketing/promotion-position')->name('marketing.promotion-position.')->group(function () {
    Route::get('list', [PromotionPositionController::class, 'list'])->name('list');
    Route::post('save', [PromotionPositionController::class, 'save'])->name('save');
    Route::post('{promotionPosition}/delete', [PromotionPositionController::class, 'delete'])->name('delete');

    Route::prefix('{promotionPosition}/banner')->name('banner.')->group(function () {
        Route::get('list', [BannerContentController::class, 'list'])->name('list');
        Route::post('save', [BannerContentController::class, 'save'])->name('save');
        Route::post('{bannerContent}/delete', [BannerContentController::class, 'delete'])->name('delete');
    });
});
