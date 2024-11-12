<?php

use App\Core\RelatedEntity\Http\Controllers\API\V3\Client\RelatedEntityController;
use Illuminate\Support\Facades\Route;

Route::prefix('related-entity')->name('related-entity.')->group(function () {
    Route::get('/', [RelatedEntityController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [RelatedEntityController::class, 'show'])->name('show');
    Route::patch('/{id}', [RelatedEntityController::class, 'signal'])->name('signal')->middleware('auth:api');
});