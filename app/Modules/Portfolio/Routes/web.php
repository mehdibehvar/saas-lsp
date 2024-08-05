<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Portfolio\Http\Controllers\PortfolioController;

Route::prefix('portfolio')->name('portfolio.')->group(function () {
    Route::get('list', [PortfolioController::class, 'list'])->name('list');
    Route::get('add', [PortfolioController::class, 'add'])->name('add');
    Route::get('{portfolio:id}/edit', [PortfolioController::class, 'edit'])->name('edit');
});
