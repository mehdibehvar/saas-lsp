<?php

use App\Core\Platform\Quickbar\Http\Controllers\API\V3\Admin\QuickbarLinkController;
use Illuminate\Support\Facades\Route;

Route::prefix('quickbar-link')->name('quickbar-link.')->middleware('auth:api')->group(function () {
    Route::get('/', [QuickbarLinkController::class, 'index'])->name('index');
    Route::get('/{id}', [QuickbarLinkController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [QuickbarLinkController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [QuickbarLinkController::class, 'signal'])->name('signal');
    Route::post('/', [QuickbarLinkController::class, 'store'])->name('store');
    Route::put('/{id}', [QuickbarLinkController::class, 'update'])->name('update');
    Route::delete('/{id}', [QuickbarLinkController::class, 'delete'])->name('delete');
});