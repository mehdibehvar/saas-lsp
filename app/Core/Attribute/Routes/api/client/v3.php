<?php

use App\Core\Attribute\Http\Controllers\API\V3\Client\AttributeValueController;
use App\Core\Attribute\Http\Controllers\API\V3\Client\AttributeController;
use Illuminate\Support\Facades\Route;

Route::prefix('attribute-value')->name('attribute-value.')->group(function () {
    Route::get('/', [AttributeValueController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [AttributeValueController::class, 'show'])->name('show');
    Route::patch('/{id}', [AttributeValueController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('attribute')->name('attribute.')->group(function () {
    Route::get('/', [AttributeController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [AttributeController::class, 'show'])->name('show');
    Route::patch('/{id}', [AttributeController::class, 'signal'])->name('signal')->middleware('auth:api');
});