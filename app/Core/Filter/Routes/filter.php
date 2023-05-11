<?php

use Illuminate\Support\Facades\Route;
use App\Core\Filter\Http\Controllers\FilterController;

Route::prefix('core/filter')->name('core.filter.')->group(function () {
    Route::get('list', [FilterController::class, 'list'])->name('list');
    Route::post('save', [FilterController::class, 'save'])->name('save');
    Route::post('{filter}/delete', [FilterController::class, 'delete'])->name('delete');
});
