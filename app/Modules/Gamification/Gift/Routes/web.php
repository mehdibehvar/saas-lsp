<?php

use App\Modules\Gamification\Gift\Http\Controllers\GiftUnlockConditionsController;
use Illuminate\Support\Facades\Route;
use App\Modules\Gamification\Gift\Http\Controllers\GiftController;

Route::prefix('gamification/gift')
    ->name('gamification.gift.')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('list', [GiftController::class, 'list'])
            ->name('list');

        Route::post('update-form', [GiftController::class, 'updateForm'])
            ->name('updateForm');

        Route::get('add', [GiftController::class, 'add'])
            ->name('add');

        Route::post('add', [GiftController::class, 'createOrUpdate'])
            ->name('store');

        Route::get('{gift}/edit', [GiftController::class, 'edit'])
            ->name('edit');

        Route::post('{gift}/edit', [GiftController::class, 'createOrUpdate'])
            ->name('update');

        Route::post('{gift}/delete', [GiftController::class, 'delete'])
            ->name('delete');
    });

// Unit assignment conditions route
Route::prefix('gamification/gift/unlock-conditions')
    ->name('gamification.giftUnlockCondition.')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('{gift}', [GiftUnlockConditionsController::class, 'list'])
            ->name('list');

        Route::post('{gift}', [GiftUnlockConditionsController::class, 'createOrUpdate'])
            ->name('store');

        Route::get('{gift}/{giftUnlockCondition}/edit', [GiftUnlockConditionsController::class, 'edit'])
            ->name('edit');

        Route::post('{gift}/{giftUnlockCondition}/update', [GiftUnlockConditionsController::class, 'createOrUpdate'])
            ->name('update');

        Route::post('{giftUnlockCondition}/delete', [GiftUnlockConditionsController::class, 'delete'])
            ->name('delete');

        Route::post('{gift}/update-form', [GiftUnlockConditionsController::class, 'updateForm'])
            ->name('updateForm');
    });
