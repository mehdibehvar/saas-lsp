<?php

use App\Core\CustomStatus\Http\Controllers\CustomStatusController;
use Illuminate\Support\Facades\Route;

Route::prefix('core/custom-status')->name('core.custom-status.')->group(function () {
    Route::get('list', [CustomStatusController::class, 'list'])->name('list');
    Route::post('save', [CustomStatusController::class, 'save'])->name('save');
    Route::post('{customStatus}/delete', [CustomStatusController::class, 'delete'])->name('delete');
});
