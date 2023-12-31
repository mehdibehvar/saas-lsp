<?php

use App\Core\Platform\Event\Http\Controllers\API\V3\Client\EventController;
use Illuminate\Support\Facades\Route;

Route::prefix('event')->name('event.')->group(function () {
    Route::get('/', [EventController::class, 'index'])->name('index');
    Route::get('/{id}', [EventController::class, 'show'])->name('show');
    Route::patch('/{id}', [EventController::class, 'signal'])->name('signal')->middleware('auth:api');
});