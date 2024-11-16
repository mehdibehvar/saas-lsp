<?php

use App\Core\ActionLog\Http\Controllers\API\V3\Client\ActionLogController;
use Illuminate\Support\Facades\Route;

Route::prefix('action-log')->name('action-log.')->group(function () {
    Route::get('/', [ActionLogController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [ActionLogController::class, 'show'])->name('show');
    Route::patch('/{id}', [ActionLogController::class, 'signal'])->name('signal')->middleware('auth:api');
});