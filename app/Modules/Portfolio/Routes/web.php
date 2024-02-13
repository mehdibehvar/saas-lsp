<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Portfolio\Http\Controllers\PortfolioController;

Route::prefix('portfolio')->name('portfolio.')->group(function (){
    Route::get('list', [PortfolioController::class, 'list'])->name('list');
    Route::get('add', [PortfolioController::class, 'addOrEdit'])->name('add');
    Route::get('{portfolio:id}/edit', [PortfolioController::class, 'addOrEdit'])->name('edit');
});
