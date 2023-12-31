<?php

use App\Modules\Gamification\Gift\Http\Controllers\API\V3\Admin\GiftController;
use App\Modules\Gamification\Gift\Http\Controllers\API\V3\Admin\UserGiftController;
use App\Modules\Gamification\Gift\Http\Controllers\API\V3\Admin\GiftUnlockConditionController;
use Illuminate\Support\Facades\Route;

Route::prefix('gift')->name('gift.')->middleware('auth:api')->group(function () {
    Route::get('/', [GiftController::class, 'index'])->name('index');
    Route::get('/{id}', [GiftController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [GiftController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [GiftController::class, 'signal'])->name('signal');
    Route::post('/', [GiftController::class, 'store'])->name('store');
    Route::put('/{id}', [GiftController::class, 'update'])->name('update');
    Route::delete('/{id}', [GiftController::class, 'delete'])->name('delete');
});
Route::prefix('user-gift')->name('user-gift.')->middleware('auth:api')->group(function () {
    Route::get('/', [UserGiftController::class, 'index'])->name('index');
    Route::get('/{id}', [UserGiftController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [UserGiftController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [UserGiftController::class, 'signal'])->name('signal');
    Route::post('/', [UserGiftController::class, 'store'])->name('store');
    Route::put('/{id}', [UserGiftController::class, 'update'])->name('update');
    Route::delete('/{id}', [UserGiftController::class, 'delete'])->name('delete');
});
Route::prefix('gift-unlock-condition')->name('gift-unlock-condition.')->middleware('auth:api')->group(function () {
    Route::get('/', [GiftUnlockConditionController::class, 'index'])->name('index');
    Route::get('/{id}', [GiftUnlockConditionController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [GiftUnlockConditionController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [GiftUnlockConditionController::class, 'signal'])->name('signal');
    Route::post('/', [GiftUnlockConditionController::class, 'store'])->name('store');
    Route::put('/{id}', [GiftUnlockConditionController::class, 'update'])->name('update');
    Route::delete('/{id}', [GiftUnlockConditionController::class, 'delete'])->name('delete');
});