<?php

use App\Modules\Marketing\Banner\Http\Controllers\API\V3\Admin\BannerController;
use Illuminate\Support\Facades\Route;

Route::prefix('banner')->name('banner.')->middleware('auth:api')->group(function () {
    Route::get('/', [BannerController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [BannerController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [BannerController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [BannerController::class, 'signal'])->name('signal');
    Route::post('/', [BannerController::class, 'store'])->name('store');
    Route::put('/{id}', [BannerController::class, 'update'])->name('update');
    Route::delete('/{id}', [BannerController::class, 'delete'])->name('delete');
});