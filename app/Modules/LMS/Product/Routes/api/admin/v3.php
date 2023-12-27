<?php

use App\Modules\LMS\Product\Http\Controllers\API\V3\Admin\ProductController;
use App\Modules\LMS\Product\Http\Controllers\API\V3\Admin\ProductItemController;
use App\Modules\LMS\Product\Http\Controllers\API\V3\Admin\CareerPathItemController;
use App\Modules\LMS\Product\Http\Controllers\API\V3\Admin\CareerPathController;
use Illuminate\Support\Facades\Route;

Route::prefix('product')->name('product.')->middleware('auth:api')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/{id}', [ProductController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [ProductController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [ProductController::class, 'signal'])->name('signal');
    Route::post('/', [ProductController::class, 'store'])->name('store');
    Route::put('/{id}', [ProductController::class, 'update'])->name('update');
    Route::delete('/{id}', [ProductController::class, 'delete'])->name('delete');
});
Route::prefix('product-item')->name('product-item.')->middleware('auth:api')->group(function () {
    Route::get('/', [ProductItemController::class, 'index'])->name('index');
    Route::get('/{id}', [ProductItemController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [ProductItemController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [ProductItemController::class, 'signal'])->name('signal');
    Route::post('/', [ProductItemController::class, 'store'])->name('store');
    Route::put('/{id}', [ProductItemController::class, 'update'])->name('update');
    Route::delete('/{id}', [ProductItemController::class, 'delete'])->name('delete');
});
Route::prefix('career-path-item')->name('career-path-item.')->middleware('auth:api')->group(function () {
    Route::get('/', [CareerPathItemController::class, 'index'])->name('index');
    Route::get('/{id}', [CareerPathItemController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [CareerPathItemController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [CareerPathItemController::class, 'signal'])->name('signal');
    Route::post('/', [CareerPathItemController::class, 'store'])->name('store');
    Route::put('/{id}', [CareerPathItemController::class, 'update'])->name('update');
    Route::delete('/{id}', [CareerPathItemController::class, 'delete'])->name('delete');
});
Route::prefix('career-path')->name('career-path.')->middleware('auth:api')->group(function () {
    Route::get('/', [CareerPathController::class, 'index'])->name('index');
    Route::get('/{id}', [CareerPathController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [CareerPathController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [CareerPathController::class, 'signal'])->name('signal');
    Route::post('/', [CareerPathController::class, 'store'])->name('store');
    Route::put('/{id}', [CareerPathController::class, 'update'])->name('update');
    Route::delete('/{id}', [CareerPathController::class, 'delete'])->name('delete');
});