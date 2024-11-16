<?php

use App\Modules\Marketing\PromotionPosition\Http\Controllers\API\V3\Client\PromotionPositionController;
use App\Modules\Marketing\PromotionPosition\Http\Controllers\API\V3\Client\BannerContentController;
use Illuminate\Support\Facades\Route;

Route::prefix('promotion-position')->name('promotion-position.')->group(function () {
    Route::get('/', [PromotionPositionController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [PromotionPositionController::class, 'show'])->name('show');
    Route::patch('/{id}', [PromotionPositionController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('banner-content')->name('banner-content.')->group(function () {
    Route::get('/', [BannerContentController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [BannerContentController::class, 'show'])->name('show');
    Route::patch('/{id}', [BannerContentController::class, 'signal'])->name('signal')->middleware('auth:api');
});