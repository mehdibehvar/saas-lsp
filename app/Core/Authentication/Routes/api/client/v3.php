<?php

use App\Core\Authentication\Http\Controllers\API\V3\Client\TemporaryCodeController;
use Illuminate\Support\Facades\Route;

Route::prefix('temporary-code')->name('temporary-code.')->group(function () {
    Route::get('/', [TemporaryCodeController::class, 'index'])->name('index');
    Route::get('/{id}', [TemporaryCodeController::class, 'show'])->name('show');
    Route::patch('/{id}', [TemporaryCodeController::class, 'signal'])->name('signal')->middleware('auth:api');
});