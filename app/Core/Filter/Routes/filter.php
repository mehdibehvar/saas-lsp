<?php

use Illuminate\Support\Facades\Route;
use App\Core\Filter\Http\Controllers\FilterController;
use App\Core\Filter\Http\Controllers\FilterValueController;


Route::prefix('core/filter')->name('core.filter.')->group(function () {
    Route::get('list', [FilterController::class, 'list'])->name('list');
    Route::post('save', [FilterController::class, 'save'])->name('save');
    Route::post('{filter}/delete', [FilterController::class, 'delete'])->name('delete');
});

Route::prefix('core/filter/value')->name('core.filter.value.')->group(function () {
    Route::post('save', [FilterValueController::class, 'save'])->name('save');
    Route::post('{value}/delete', [FilterValueController::class, 'delete'])->name('delete');
});
