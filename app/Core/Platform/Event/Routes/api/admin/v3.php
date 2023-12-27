<?php

use App\Core\Platform\Event\Http\Controllers\API\V3\Admin\EventController;
use Illuminate\Support\Facades\Route;

Route::prefix('event')->name('event.')->middleware('auth:api')->group(function () {
    Route::get('/', [EventController::class, 'index'])->name('index');
    Route::get('/{id}', [EventController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [EventController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [EventController::class, 'signal'])->name('signal');
    Route::post('/', [EventController::class, 'store'])->name('store');
    Route::put('/{id}', [EventController::class, 'update'])->name('update');
    Route::delete('/{id}', [EventController::class, 'delete'])->name('delete');
});