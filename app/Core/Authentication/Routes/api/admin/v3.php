<?php

use App\Core\Authentication\Http\Controllers\API\V3\Admin\TemporaryCodeController;
use Illuminate\Support\Facades\Route;

Route::prefix('temporary-code')->name('temporary-code.')->middleware('auth:api')->group(function () {
    Route::get('/', [TemporaryCodeController::class, 'index'])->name('index');
    Route::get('/{id}', [TemporaryCodeController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [TemporaryCodeController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [TemporaryCodeController::class, 'signal'])->name('signal');
    Route::post('/', [TemporaryCodeController::class, 'store'])->name('store');
    Route::put('/{id}', [TemporaryCodeController::class, 'update'])->name('update');
    Route::delete('/{id}', [TemporaryCodeController::class, 'delete'])->name('delete');
});