<?php

use App\Core\Attribute\Http\Controllers\API\V3\Admin\AttributeValueController;
use App\Core\Attribute\Http\Controllers\API\V3\Admin\AttributeController;
use Illuminate\Support\Facades\Route;

Route::prefix('attribute-value')->name('attribute-value.')->middleware('auth:api')->group(function () {
    Route::get('/', [AttributeValueController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [AttributeValueController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [AttributeValueController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [AttributeValueController::class, 'signal'])->name('signal');
    Route::post('/', [AttributeValueController::class, 'store'])->name('store');
    Route::put('/{id}', [AttributeValueController::class, 'update'])->name('update');
    Route::delete('/{id}', [AttributeValueController::class, 'delete'])->name('delete');
});
Route::prefix('attribute')->name('attribute.')->middleware('auth:api')->group(function () {
    Route::get('/', [AttributeController::class, 'index'])->name('index');
    Route::get('/{term_id}/all', [AttributeController::class,'getAllAttributesForEntity'])->name('all');
    Route::get('/{id}/{field?}', [AttributeController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [AttributeController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [AttributeController::class, 'signal'])->name('signal');
    Route::post('/', [AttributeController::class, 'store'])->name('store');
    Route::put('/{id}', [AttributeController::class, 'update'])->name('update');
    Route::delete('/{id}', [AttributeController::class, 'delete'])->name('delete');
});
