<?php

use App\Core\ActionLog\Http\Controllers\API\V3\Admin\ActionLogController;
use Illuminate\Support\Facades\Route;

Route::prefix('action-log')->name('action-log.')->middleware('auth:api')->group(function () {
    Route::get('/', [ActionLogController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [ActionLogController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [ActionLogController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [ActionLogController::class, 'signal'])->name('signal');
    Route::post('/', [ActionLogController::class, 'store'])->name('store');
    Route::put('/{id}', [ActionLogController::class, 'update'])->name('update');
    Route::delete('/{id}', [ActionLogController::class, 'delete'])->name('delete');
});