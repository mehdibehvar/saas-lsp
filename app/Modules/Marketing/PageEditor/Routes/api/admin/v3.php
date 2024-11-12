<?php

use App\Modules\Marketing\PageEditor\Http\Controllers\API\V3\Admin\PageMetaController;
use App\Modules\Marketing\PageEditor\Http\Controllers\API\V3\Admin\PageMetaHistoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('page-meta')->name('page-meta.')->middleware('auth:api')->group(function () {
    Route::get('/', [PageMetaController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [PageMetaController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [PageMetaController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [PageMetaController::class, 'signal'])->name('signal');
    Route::post('/', [PageMetaController::class, 'store'])->name('store');
    Route::put('/{id}', [PageMetaController::class, 'update'])->name('update');
    Route::delete('/{id}', [PageMetaController::class, 'delete'])->name('delete');
});
Route::prefix('page-meta-history')->name('page-meta-history.')->middleware('auth:api')->group(function () {
    Route::get('/', [PageMetaHistoryController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [PageMetaHistoryController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [PageMetaHistoryController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [PageMetaHistoryController::class, 'signal'])->name('signal');
    Route::post('/', [PageMetaHistoryController::class, 'store'])->name('store');
    Route::put('/{id}', [PageMetaHistoryController::class, 'update'])->name('update');
    Route::delete('/{id}', [PageMetaHistoryController::class, 'delete'])->name('delete');
});