<?php

use App\Modules\Gamification\Badge\Http\Controllers\API\V3\Client\BadgeController;
use App\Modules\Gamification\Badge\Http\Controllers\API\V3\Client\UserBadgeController;
use Illuminate\Support\Facades\Route;

Route::prefix('badge')->name('badge.')->group(function () {
    Route::get('/', [BadgeController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [BadgeController::class, 'show'])->name('show');
    Route::patch('/{id}', [BadgeController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('user-badge')->name('user-badge.')->group(function () {
    Route::get('/', [UserBadgeController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [UserBadgeController::class, 'show'])->name('show');
    Route::patch('/{id}', [UserBadgeController::class, 'signal'])->name('signal')->middleware('auth:api');
});