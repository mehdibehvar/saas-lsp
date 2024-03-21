<?php

use App\Modules\Portfolio\Http\Controllers\API\V3\Admin\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::prefix('portfolio')->name('portfolio.')->middleware('auth:api')->group(function () {
    Route::get('/', [PortfolioController::class, 'index'])->name('index');
    Route::get('/{id}', [PortfolioController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [PortfolioController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [PortfolioController::class, 'signal'])->name('signal');
    Route::post('/', [PortfolioController::class, 'store'])->name('store');
    Route::post('/{id}/gallery', [PortfolioController::class, 'gallery'])->name('gallery');
    Route::put('/{id}', [PortfolioController::class, 'update'])->name('update');
    Route::delete('/{id}', [PortfolioController::class, 'delete'])->name('delete');
});
