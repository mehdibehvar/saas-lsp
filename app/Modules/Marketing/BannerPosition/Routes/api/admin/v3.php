<?php

declare(strict_types=1);

use App\Modules\Marketing\BannerPosition\Http\Controllers\API\V3\Admin\BannerPositionController;
use App\Modules\Marketing\BannerPosition\Http\Controllers\API\V3\Admin\BannerPositionSlidesController;
use Illuminate\Support\Facades\Route;

Route::prefix('banner-position')->name('banner-position.')->middleware('auth:api')->group(function () {
    Route::get('/', [BannerPositionController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [BannerPositionController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [BannerPositionController::class, 'show'])->name('show');
    Route::patch('/{id}', [BannerPositionController::class, 'signal'])->name('signal');
    Route::post('/', [BannerPositionController::class, 'store'])->name('store');
    Route::put('/{id}', [BannerPositionController::class, 'update'])->name('update');
    Route::delete('/{id}', [BannerPositionController::class, 'delete'])->name('delete');
});
Route::prefix('banner-position-slides')->name('banner-position-slides.')->middleware('auth:api')->group(function () {
    Route::get('/', [BannerPositionSlidesController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [BannerPositionSlidesController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [BannerPositionSlidesController::class, 'show'])->name('show');
    Route::patch('/{id}', [BannerPositionSlidesController::class, 'signal'])->name('signal');
    Route::post('/', [BannerPositionSlidesController::class, 'store'])->name('store');
    Route::put('/{id}', [BannerPositionSlidesController::class, 'update'])->name('update');
    Route::delete('/{id}', [BannerPositionSlidesController::class, 'delete'])->name('delete');

    Route::post('/update-order', [BannerPositionSlidesController::class, 'updateOrder'])->name('update-order');
});
