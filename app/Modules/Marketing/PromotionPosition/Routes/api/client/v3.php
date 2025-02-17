<?php

use App\Modules\Marketing\PromotionPosition\Http\Controllers\API\V3\Client\BannerPositionController;
use App\Modules\Marketing\PromotionPosition\Http\Controllers\API\V3\Client\BannerPositionSlidesController;
use Illuminate\Support\Facades\Route;

Route::prefix('promotion-position')->name('promotion-position.')->group(function () {
    Route::get('/', [BannerPositionController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [BannerPositionController::class, 'show'])->name('show');
    Route::patch('/{id}', [BannerPositionController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('banner-content')->name('banner-content.')->group(function () {
    Route::get('/', [BannerPositionSlidesController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [BannerPositionSlidesController::class, 'show'])->name('show');
    Route::patch('/{id}', [BannerPositionSlidesController::class, 'signal'])->name('signal')->middleware('auth:api');
});
