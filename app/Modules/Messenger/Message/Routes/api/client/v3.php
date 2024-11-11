<?php

use App\Modules\Messenger\Message\Http\Controllers\API\V3\Client\MessageController;
use Illuminate\Support\Facades\Route;

Route::prefix('message')->name('message.')->group(function () {
    Route::get('/', [MessageController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [MessageController::class, 'show'])->name('show');
    Route::patch('/{id}', [MessageController::class, 'signal'])->name('signal')->middleware('auth:api');
});