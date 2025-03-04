<?php

declare(strict_types=1);

use App\Modules\Marketing\BannerPosition\Http\Controllers\API\V3\Client\BannerPositionController;
use App\Modules\Marketing\BannerPosition\Http\Controllers\API\V3\Client\BannerPositionSlidesController;
use Illuminate\Support\Facades\Route;

Route::prefix('banner-position')->name('banner-position.')->group(function () {
    Route::get('/', [BannerPositionController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [BannerPositionController::class, 'show'])->name('show');
    Route::patch('/{id}', [BannerPositionController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('banner-position-slides')->name('banner-position-slides.')->group(function () {
    Route::get('/', [BannerPositionSlidesController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [BannerPositionSlidesController::class, 'show'])->name('show');
    Route::patch('/{id}', [BannerPositionSlidesController::class, 'signal'])->name('signal')->middleware('auth:api');
});
