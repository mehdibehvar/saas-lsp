<?php

use App\Modules\Gamification\Gift\Entities\Gift;
use App\Modules\Gamification\Gift\Http\Controllers\GiftUnlockConditionsController;
use Illuminate\Support\Facades\Route;
use App\Modules\Gamification\Gift\Http\Controllers\GiftController;

Route::prefix('gamification/gift')
    ->name('gamification.gift.')
    ->group(function () {
        Route::get('list', [GiftController::class, 'list'])
            ->can('viewAny', Gift::class)
            ->name('list');

        Route::get('add', [GiftController::class, 'add'])
            ->can('create', Gift::class)
            ->name('add');

        Route::post('add', [GiftController::class, 'createOrUpdate'])
            ->can('create', Gift::class)
            ->name('store');

        Route::get('{gift}/edit', [GiftController::class, 'edit'])
            ->can('update', 'gift')
            ->name('edit');

        Route::post('{gift}/edit', [GiftController::class, 'createOrUpdate'])
            ->can('update', 'gift')
            ->name('update');

        Route::post('{gift}/delete', [GiftController::class, 'delete'])
            ->can('delete', 'gift')
            ->name('delete');

        Route::post('update-form', [GiftController::class, 'updateForm'])
            ->can('create', Gift::class)
            ->name('updateForm');
    });

// Unit assignment conditions route
Route::prefix('gamification/gift/unlock-conditions')
    ->name('gamification.giftUnlockCondition.')
    ->group(function () {
        Route::get('{gift}', [GiftUnlockConditionsController::class, 'list'])
            ->can('view', 'gift')
            ->name('list');

        Route::post('{gift}', [GiftUnlockConditionsController::class, 'createOrUpdate'])
            ->can('update', 'gift')
            ->name('store');

        Route::get('{gift}/{giftUnlockCondition}/edit', [GiftUnlockConditionsController::class, 'edit'])
            ->can('update', 'gift')
            ->name('edit');

        Route::post('{gift}/{giftUnlockCondition}/update', [GiftUnlockConditionsController::class, 'createOrUpdate'])
            ->can('update', 'gift')
            ->name('update');

        Route::post('{giftUnlockCondition}/delete', [GiftUnlockConditionsController::class, 'delete'])
            ->can('update', 'gift')
            ->name('delete');

        Route::post('{gift}/update-form', [GiftUnlockConditionsController::class, 'updateForm'])
            ->can('update', 'gift')
            ->name('updateForm');
    });
