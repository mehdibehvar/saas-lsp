<?php

use App\Core\Brand\Http\Controllers\API\V3\Admin\BrandController;
use Illuminate\Support\Facades\Route;

Route::prefix('brand')->name('brand.')->middleware('auth:api')->group(function () {
    Route::get('/', [BrandController::class, 'index'])->name('index');
    Route::get('/{id}', [BrandController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [BrandController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [BrandController::class, 'signal'])->name('signal');
    Route::post('/', [BrandController::class, 'store'])->name('store');
    Route::put('/{id}', [BrandController::class, 'update'])->name('update');
    Route::delete('/{id}', [BrandController::class, 'delete'])->name('delete');
});