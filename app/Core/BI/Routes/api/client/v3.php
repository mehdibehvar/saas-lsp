<?php

use App\Core\BI\Http\Controllers\API\V3\Client\WidgetController;
use App\Core\BI\Http\Controllers\API\V3\Client\DashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('widget')->name('widget.')->group(function () {
    Route::get('/', [WidgetController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [WidgetController::class, 'show'])->name('show');
    Route::patch('/{id}', [WidgetController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [DashboardController::class, 'show'])->name('show');
    Route::patch('/{id}', [DashboardController::class, 'signal'])->name('signal')->middleware('auth:api');
});