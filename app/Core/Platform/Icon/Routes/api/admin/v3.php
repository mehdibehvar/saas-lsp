<?php

use App\Core\Platform\Icon\Http\Controllers\API\V3\Admin\IconController;
use Illuminate\Support\Facades\Route;

Route::prefix('icon')->name('icon.')->middleware('auth:api')->group(function () {
    Route::get('/', [IconController::class, 'index'])->name('index');
    Route::get('/{id}', [IconController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [IconController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [IconController::class, 'signal'])->name('signal');
    Route::post('/', [IconController::class, 'store'])->name('store');
    Route::put('/{id}', [IconController::class, 'update'])->name('update');
    Route::delete('/{id}', [IconController::class, 'delete'])->name('delete');
});