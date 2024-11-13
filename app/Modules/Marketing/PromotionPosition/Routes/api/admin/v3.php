<?php

use App\Modules\Marketing\PromotionPosition\Http\Controllers\API\V3\Admin\PromotionPositionController;
use App\Modules\Marketing\PromotionPosition\Http\Controllers\API\V3\Admin\BannerContentController;
use Illuminate\Support\Facades\Route;

Route::prefix('promotion-position')->name('promotion-position.')->middleware('auth:api')->group(function () {
    Route::get('/', [PromotionPositionController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [PromotionPositionController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [PromotionPositionController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [PromotionPositionController::class, 'signal'])->name('signal');
    Route::post('/', [PromotionPositionController::class, 'store'])->name('store');
    Route::put('/{id}', [PromotionPositionController::class, 'update'])->name('update');
    Route::delete('/{id}', [PromotionPositionController::class, 'delete'])->name('delete');
});
Route::prefix('banner-content')->name('banner-content.')->middleware('auth:api')->group(function () {
    Route::get('/', [BannerContentController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [BannerContentController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [BannerContentController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [BannerContentController::class, 'signal'])->name('signal');
    Route::post('/', [BannerContentController::class, 'store'])->name('store');
    Route::put('/{id}', [BannerContentController::class, 'update'])->name('update');
    Route::delete('/{id}', [BannerContentController::class, 'delete'])->name('delete');
});