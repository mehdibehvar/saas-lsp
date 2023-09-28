<?php

use App\Core\Brand\Http\Controllers\BrandController;
use Illuminate\Support\Facades\Route;

Route::prefix('core/brand')->name('core.brand.')->group(function () {
    Route::get('list', [BrandController::class, 'list'])->name('list');
    Route::post('save', [BrandController::class, 'save'])->name('save');
    Route::post('{brand}/delete', [BrandController::class, 'delete'])->name('delete');
});
