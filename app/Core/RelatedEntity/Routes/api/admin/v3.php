<?php

use App\Core\RelatedEntity\Http\Controllers\API\V3\Admin\RelatedEntityController;
use Illuminate\Support\Facades\Route;

Route::prefix('related-entity')->name('related-entity.')->middleware('auth:api')->group(function () {
    Route::get('/', [RelatedEntityController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [RelatedEntityController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [RelatedEntityController::class, 'show'])->name('show');
    Route::patch('/{id}', [RelatedEntityController::class, 'signal'])->name('signal');
    Route::post('/', [RelatedEntityController::class, 'store'])->name('store');
    Route::put('/{id}', [RelatedEntityController::class, 'update'])->name('update');
    Route::delete('/{id}', [RelatedEntityController::class, 'delete'])->name('delete');
});