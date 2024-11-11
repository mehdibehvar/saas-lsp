<?php

use App\Modules\Portfolio\Http\Controllers\API\V3\Admin\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::prefix('portfolio')->name('portfolio.')->middleware('auth:api')->group(function () {
    Route::get('/', [PortfolioController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [PortfolioController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [PortfolioController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [PortfolioController::class, 'signal'])->name('signal');
    Route::post('/', [PortfolioController::class, 'store'])->name('store');
    Route::put('/{id}', [PortfolioController::class, 'update'])->name('update');
    Route::delete('/{id}', [PortfolioController::class, 'delete'])->name('delete');
});
