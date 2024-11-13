<?php

use App\Core\CustomStatus\Http\Controllers\API\V3\Client\CustomStatusController;
use Illuminate\Support\Facades\Route;

Route::prefix('custom-status')->name('custom-status.')->group(function () {
    Route::get('/', [CustomStatusController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [CustomStatusController::class, 'show'])->name('show');
    Route::patch('/{id}', [CustomStatusController::class, 'signal'])->name('signal')->middleware('auth:api');
});