<?php

use App\Modules\Gamification\Gift\Http\Controllers\API\V3\Client\GiftController;
use App\Modules\Gamification\Gift\Http\Controllers\API\V3\Client\UserGiftController;
use App\Modules\Gamification\Gift\Http\Controllers\API\V3\Client\GiftUnlockConditionController;
use Illuminate\Support\Facades\Route;

Route::prefix('gift')->name('gift.')->group(function () {
    Route::get('/', [GiftController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [GiftController::class, 'show'])->name('show');
    Route::patch('/{id}', [GiftController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('user-gift')->name('user-gift.')->group(function () {
    Route::get('/', [UserGiftController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [UserGiftController::class, 'show'])->name('show');
    Route::patch('/{id}', [UserGiftController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('gift-unlock-condition')->name('gift-unlock-condition.')->group(function () {
    Route::get('/', [GiftUnlockConditionController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [GiftUnlockConditionController::class, 'show'])->name('show');
    Route::patch('/{id}', [GiftUnlockConditionController::class, 'signal'])->name('signal')->middleware('auth:api');
});