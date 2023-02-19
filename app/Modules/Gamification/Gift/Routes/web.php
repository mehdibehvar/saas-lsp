<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Gamification\Gift\Http\Controllers\GiftController;

Route::prefix('gamification/gift')
    ->name('gamification.gift.')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('list', [GiftController::class, 'list'])
            ->name('list');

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
