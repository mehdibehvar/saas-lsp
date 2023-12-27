<?php

use App\Core\BI\Http\Controllers\API\V3\Admin\WidgetController;
use App\Core\BI\Http\Controllers\API\V3\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('widget')->name('widget.')->middleware('auth:api')->group(function () {
    Route::get('/', [WidgetController::class, 'index'])->name('index');
    Route::get('/{id}', [WidgetController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [WidgetController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [WidgetController::class, 'signal'])->name('signal');
    Route::post('/', [WidgetController::class, 'store'])->name('store');
    Route::put('/{id}', [WidgetController::class, 'update'])->name('update');
    Route::delete('/{id}', [WidgetController::class, 'delete'])->name('delete');
});
Route::prefix('dashboard')->name('dashboard.')->middleware('auth:api')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    Route::get('/{id}', [DashboardController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [DashboardController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [DashboardController::class, 'signal'])->name('signal');
    Route::post('/', [DashboardController::class, 'store'])->name('store');
    Route::put('/{id}', [DashboardController::class, 'update'])->name('update');
    Route::delete('/{id}', [DashboardController::class, 'delete'])->name('delete');
});