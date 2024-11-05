<?php

use App\Modules\Gamification\Badge\Http\Controllers\API\V3\Admin\BadgeController;
use App\Modules\Gamification\Badge\Http\Controllers\API\V3\Admin\UserBadgeController;
use Illuminate\Support\Facades\Route;

Route::prefix('badge')->name('badge.')->middleware('auth:api')->group(function () {
    Route::get('/', [BadgeController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [BadgeController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [BadgeController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [BadgeController::class, 'signal'])->name('signal');
    Route::post('/', [BadgeController::class, 'store'])->name('store');
    Route::put('/{id}', [BadgeController::class, 'update'])->name('update');
    Route::delete('/{id}', [BadgeController::class, 'delete'])->name('delete');
});
Route::prefix('user-badge')->name('user-badge.')->middleware('auth:api')->group(function () {
    Route::get('/', [UserBadgeController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [UserBadgeController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [UserBadgeController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [UserBadgeController::class, 'signal'])->name('signal');
    Route::post('/', [UserBadgeController::class, 'store'])->name('store');
    Route::put('/{id}', [UserBadgeController::class, 'update'])->name('update');
    Route::delete('/{id}', [UserBadgeController::class, 'delete'])->name('delete');
});