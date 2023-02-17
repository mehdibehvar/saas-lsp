<?php

use App\Modules\Gamification\Badge\Http\Controllers\BadgeController;
use Illuminate\Support\Facades\Route;

Route::prefix('gamification/badge')
    ->middleware('auth')
    ->name('gamification.badge.')
    ->group(function () {
        Route::get('list', [BadgeController::class, 'list'])
            ->name('list');

        Route::get('add', [BadgeController::class, 'add'])
            ->name('add');

        Route::post('add', [BadgeController::class, 'createOrUpdate'])
            ->name('store');

        Route::get('{badge}/edit', [BadgeController::class, 'edit'])
            ->name('edit');

        Route::post('{badge}/edit', [BadgeController::class, 'createOrUpdate'])
            ->name('update');

        Route::post('{badge}/delete', [BadgeController::class, 'delete'])
            ->name('delete');
    });
