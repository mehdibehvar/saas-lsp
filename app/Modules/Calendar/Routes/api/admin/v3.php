<?php

use App\Modules\Calendar\Http\Controllers\API\V3\Admin\OccasionController;
use Illuminate\Support\Facades\Route;

Route::prefix('occasion')->name('occasion.')->middleware('auth:api')->group(function () {
    Route::get('/', [OccasionController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [OccasionController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [OccasionController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [OccasionController::class, 'signal'])->name('signal');
    Route::post('/', [OccasionController::class, 'store'])->name('store');
    Route::put('/{id}', [OccasionController::class, 'update'])->name('update');
    Route::delete('/{id}', [OccasionController::class, 'delete'])->name('delete');
});