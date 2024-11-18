<?php

use App\Modules\Messenger\Report\Http\Controllers\API\V3\Admin\ReportController;
use Illuminate\Support\Facades\Route;

Route::prefix('report')->name('report.')->middleware('auth:api')->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [ReportController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [ReportController::class, 'show'])->name('show');
    Route::patch('/{id}', [ReportController::class, 'signal'])->name('signal');
    Route::post('/', [ReportController::class, 'store'])->name('store');
    Route::put('/{id}', [ReportController::class, 'update'])->name('update');
    Route::delete('/{id}', [ReportController::class, 'delete'])->name('delete');
});