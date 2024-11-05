<?php

use App\Modules\Marketing\Banner\Http\Controllers\API\V3\Client\BannerController;
use Illuminate\Support\Facades\Route;

Route::prefix('banner')->name('banner.')->group(function () {
    Route::get('/', [BannerController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [BannerController::class, 'show'])->name('show');
    Route::patch('/{id}', [BannerController::class, 'signal'])->name('signal')->middleware('auth:api');
});