<?php

use App\Modules\LMS\Product\Http\Controllers\API\V3\Client\ProductController;
use App\Modules\LMS\Product\Http\Controllers\API\V3\Client\ProductItemController;
use App\Modules\LMS\Product\Http\Controllers\API\V3\Client\CareerPathItemController;
use App\Modules\LMS\Product\Http\Controllers\API\V3\Client\CareerPathController;
use Illuminate\Support\Facades\Route;

Route::prefix('product')->name('product.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/{id}', [ProductController::class, 'show'])->name('show');
    Route::patch('/{id}', [ProductController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('product-item')->name('product-item.')->group(function () {
    Route::get('/', [ProductItemController::class, 'index'])->name('index');
    Route::get('/{id}', [ProductItemController::class, 'show'])->name('show');
    Route::patch('/{id}', [ProductItemController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('career-path-item')->name('career-path-item.')->group(function () {
    Route::get('/', [CareerPathItemController::class, 'index'])->name('index');
    Route::get('/{id}', [CareerPathItemController::class, 'show'])->name('show');
    Route::patch('/{id}', [CareerPathItemController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('career-path')->name('career-path.')->group(function () {
    Route::get('/', [CareerPathController::class, 'index'])->name('index');
    Route::get('/{id}', [CareerPathController::class, 'show'])->name('show');
    Route::patch('/{id}', [CareerPathController::class, 'signal'])->name('signal')->middleware('auth:api');
});