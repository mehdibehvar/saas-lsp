<?php

use App\Core\SuperType\Http\Controllers\API\V3\Admin\SuperTypeController;
use Illuminate\Support\Facades\Route;

Route::prefix('super-type')->name('super-type.')->middleware('auth:api')->group(function () {
    Route::get('/', [SuperTypeController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [SuperTypeController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [SuperTypeController::class, 'show'])->name('show');
    Route::patch('/{id}', [SuperTypeController::class, 'signal'])->name('signal');
    Route::post('/', [SuperTypeController::class, 'store'])->name('store');
    Route::put('/{id}', [SuperTypeController::class, 'update'])->name('update');
    Route::delete('/{id}', [SuperTypeController::class, 'delete'])->name('delete');
});