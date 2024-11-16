<?php

use App\Modules\Messenger\Message\Http\Controllers\API\V3\Admin\MessageController;
use Illuminate\Support\Facades\Route;

Route::prefix('message')->name('message.')->middleware('auth:api')->group(function () {
    Route::get('/', [MessageController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [MessageController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [MessageController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [MessageController::class, 'signal'])->name('signal');
    Route::post('/', [MessageController::class, 'store'])->name('store');
    Route::put('/{id}', [MessageController::class, 'update'])->name('update');
    Route::delete('/{id}', [MessageController::class, 'delete'])->name('delete');
});