<?php

declare(strict_types=1);

use App\Modules\Portfolio\Http\Controllers\API\V3\Client\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::prefix('portfolio')->name('portfolio.')->group(function () {
    Route::get('/', [PortfolioController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [PortfolioController::class, 'show'])->name('show');
    Route::patch('/{id}', [PortfolioController::class, 'signal'])->name('signal')->middleware('auth:api');
});
