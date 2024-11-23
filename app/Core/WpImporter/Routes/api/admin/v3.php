<?php

use App\Core\WpImporter\Http\Controllers\API\V3\Admin\ImportSiteController;
use App\Core\WpImporter\Http\Controllers\API\V3\Admin\ImportLogController;
use Illuminate\Support\Facades\Route;

Route::prefix('import-site')->name('import-site.')->middleware('auth:api')->group(function () {
    Route::get('/', [ImportSiteController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [ImportSiteController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [ImportSiteController::class, 'show'])->name('show');
    Route::patch('/{id}', [ImportSiteController::class, 'signal'])->name('signal');
    Route::post('/', [ImportSiteController::class, 'store'])->name('store');
    Route::put('/{id}', [ImportSiteController::class, 'update'])->name('update');
    Route::delete('/{id}', [ImportSiteController::class, 'delete'])->name('delete');
});
Route::prefix('import-log')->name('import-log.')->middleware('auth:api')->group(function () {
    Route::get('/', [ImportLogController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [ImportLogController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [ImportLogController::class, 'show'])->name('show');
    Route::patch('/{id}', [ImportLogController::class, 'signal'])->name('signal');
    Route::post('/', [ImportLogController::class, 'store'])->name('store');
    Route::put('/{id}', [ImportLogController::class, 'update'])->name('update');
    Route::delete('/{id}', [ImportLogController::class, 'delete'])->name('delete');
});