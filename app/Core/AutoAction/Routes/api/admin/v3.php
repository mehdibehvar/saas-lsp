<?php

use App\Core\AutoAction\Http\Controllers\API\V3\Admin\AutoActionController;
use Illuminate\Support\Facades\Route;

Route::prefix('auto-action')->name('auto-action.')->middleware('auth:api')->group(function () {
    Route::get('/', [AutoActionController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [AutoActionController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [AutoActionController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [AutoActionController::class, 'signal'])->name('signal');
    Route::post('/', [AutoActionController::class, 'store'])->name('store');
    Route::put('/{id}', [AutoActionController::class, 'update'])->name('update');
    Route::delete('/{id}', [AutoActionController::class, 'delete'])->name('delete');
});