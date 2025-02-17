<?php

use App\Modules\Marketing\PromotionPosition\Http\Controllers\API\V3\Admin\BannerPositionController;
use App\Modules\Marketing\PromotionPosition\Http\Controllers\API\V3\Admin\BannerContentController;
use Illuminate\Support\Facades\Route;

Route::prefix('promotion-position')->name('promotion-position.')->middleware('auth:api')->group(function () {
    Route::get('/', [BannerPositionController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [BannerPositionController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [BannerPositionController::class, 'show'])->name('show');
    Route::patch('/{id}', [BannerPositionController::class, 'signal'])->name('signal');
    Route::post('/', [BannerPositionController::class, 'store'])->name('store');
    Route::put('/{id}', [BannerPositionController::class, 'update'])->name('update');
    Route::delete('/{id}', [BannerPositionController::class, 'delete'])->name('delete');
});
Route::prefix('banner-content')->name('banner-content.')->middleware('auth:api')->group(function () {
    Route::get('/', [BannerContentController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [BannerContentController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [BannerContentController::class, 'show'])->name('show');
    Route::patch('/{id}', [BannerContentController::class, 'signal'])->name('signal');
    Route::post('/', [BannerContentController::class, 'store'])->name('store');
    Route::put('/{id}', [BannerContentController::class, 'update'])->name('update');
    Route::delete('/{id}', [BannerContentController::class, 'delete'])->name('delete');
});
