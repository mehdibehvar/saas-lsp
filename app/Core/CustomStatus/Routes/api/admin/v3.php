<?php

use App\Core\CustomStatus\Http\Controllers\API\V3\Admin\CustomStatusController;
use Illuminate\Support\Facades\Route;

Route::prefix('custom-status')->name('custom-status.')->middleware('auth:api')->group(function () {
    Route::get('/', [CustomStatusController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [CustomStatusController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [CustomStatusController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [CustomStatusController::class, 'signal'])->name('signal');
    Route::post('/', [CustomStatusController::class, 'store'])->name('store');
    Route::put('/{id}', [CustomStatusController::class, 'update'])->name('update');
    Route::delete('/{id}', [CustomStatusController::class, 'delete'])->name('delete');
});