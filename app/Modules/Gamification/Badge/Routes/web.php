<?php

use App\Modules\Gamification\Badge\Entities\Badge;
use App\Modules\Gamification\Badge\Http\Controllers\BadgeController;
use Illuminate\Support\Facades\Route;

Route::prefix('gamification/badge')
    ->name('gamification.badge.')
    ->group(function () {
        Route::get('list', [BadgeController::class, 'list'])
            ->can('viewAny', Badge::class)
            ->name('list');

        Route::get('add', [BadgeController::class, 'add'])
            ->can('create', Badge::class)
            ->name('add');

        Route::post('add', [BadgeController::class, 'createOrUpdate'])
            ->can('create', Badge::class)
            ->name('store');

        Route::get('{badge}/edit', [BadgeController::class, 'edit'])
            ->can('update', 'badge')
            ->name('edit');

        Route::post('{badge}/edit', [BadgeController::class, 'createOrUpdate'])
            ->can('update', 'badge')
            ->name('update');

        Route::post('{badge}/delete', [BadgeController::class, 'delete'])
            ->can('delete', 'badge')
            ->name('delete');
    });
