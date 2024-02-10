<?php

use App\Core\Brand\Http\Controllers\API\V3\Client\BrandController;
use Illuminate\Support\Facades\Route;

Route::prefix('brand')->name('brand.')->group(function () {
    Route::get('/', [BrandController::class, 'index'])->name('index');
    Route::get('/{id}', [BrandController::class, 'show'])->name('show');
    Route::post('', [BrandController::class, 'store'])->name('store');
    Route::put('{id}', [BrandController::class, 'update'])->name('update');
    Route::patch('/{id}', [BrandController::class, 'signal'])->name('signal')->middleware('auth:api');
});

Route::prefix('brand')->name('brand.')->group(function () {
    Route::get('/', [BrandController::class, 'index'])->name('index');
    Route::get('/{id}', [BrandController::class, 'show'])->name('show');
    Route::patch('/{id}', [BrandController::class, 'signal'])->name('signal')->middleware('auth:api');
});