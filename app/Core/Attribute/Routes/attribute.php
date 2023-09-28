<?php

use Illuminate\Support\Facades\Route;
use App\Core\Attribute\Http\Controllers\AttributeController;
use App\Core\Attribute\Http\Controllers\AttributeValueController;


Route::prefix('core/attribute')->name('core.attribute.')->group(function () {
    Route::get('list', [AttributeController::class, 'list'])->name('list');
    Route::post('save', [AttributeController::class, 'save'])->name('save');
    Route::post('{attribute}/delete', [AttributeController::class, 'delete'])->name('delete');
});

Route::prefix('core/attribute/value')->name('core.attribute.value.')->group(function () {
    Route::post('save', [AttributeValueController::class, 'save'])->name('save');
    Route::post('{value}/delete', [AttributeValueController::class, 'delete'])->name('delete');
});
