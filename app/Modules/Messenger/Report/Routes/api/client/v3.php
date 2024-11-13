<?php

use App\Modules\Messenger\Report\Http\Controllers\API\V3\Client\ReportController;
use Illuminate\Support\Facades\Route;

Route::prefix('report')->name('report.')->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [ReportController::class, 'show'])->name('show');
    Route::patch('/{id}', [ReportController::class, 'signal'])->name('signal')->middleware('auth:api');
});