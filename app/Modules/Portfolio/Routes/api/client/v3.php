<?php

use App\Modules\Portfolio\Http\Controllers\API\V3\Client\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::prefix('portfolio')->name('portfolio.')->group(function () {
    Route::get('/', [PortfolioController::class, 'index'])->name('index');
    Route::get('/{id}', [PortfolioController::class, 'show'])->name('show');
    Route::post('/', [PortfolioController::class, 'store'])->name('store');
    Route::put('/{id}', [PortfolioController::class, 'update'])->name('update');
    Route::delete('/{id}', [PortfolioController::class, 'delete'])->name('delete');
    Route::patch('/{id}', [PortfolioController::class, 'signal'])->name('signal')->middleware('auth:api');
});
