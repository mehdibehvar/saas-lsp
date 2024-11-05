<?php

use App\Core\WpImporter\Http\Controllers\API\V3\Client\ImportSiteController;
use App\Core\WpImporter\Http\Controllers\API\V3\Client\ImportLogController;
use Illuminate\Support\Facades\Route;

Route::prefix('import-site')->name('import-site.')->group(function () {
    Route::get('/', [ImportSiteController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [ImportSiteController::class, 'show'])->name('show');
    Route::patch('/{id}', [ImportSiteController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('import-log')->name('import-log.')->group(function () {
    Route::get('/', [ImportLogController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [ImportLogController::class, 'show'])->name('show');
    Route::patch('/{id}', [ImportLogController::class, 'signal'])->name('signal')->middleware('auth:api');
});