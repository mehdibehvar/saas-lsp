<?php

use App\Modules\Marketing\PageEditor\Http\Controllers\API\V3\Client\PageMetaController;
use App\Modules\Marketing\PageEditor\Http\Controllers\API\V3\Client\PageMetaHistoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('page-meta')->name('page-meta.')->group(function () {
    Route::get('/', [PageMetaController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [PageMetaController::class, 'show'])->name('show');
    Route::patch('/{id}', [PageMetaController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('page-meta-history')->name('page-meta-history.')->group(function () {
    Route::get('/', [PageMetaHistoryController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [PageMetaHistoryController::class, 'show'])->name('show');
    Route::patch('/{id}', [PageMetaHistoryController::class, 'signal'])->name('signal')->middleware('auth:api');
});