<?php

use App\Core\Brand\Http\Controllers\BrandController;
use Illuminate\Support\Facades\Route;

Route::prefix('core/brand')->name('core.brand.')->group(function () {
    Route::get('list', [BrandController::class, 'list'])->name('list');
    Route::get('add', [BrandController::class, 'add'])->name('add');
    Route::get('{brand:id}/edit', [BrandController::class, 'edit'])->name('edit');
    Route::post('save', [BrandController::class, 'save'])->name('save');
    Route::post('{brand:id}/delete', [BrandController::class, 'delete'])->name('delete');
});
