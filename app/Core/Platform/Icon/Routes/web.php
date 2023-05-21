<?php

use App\Core\Platform\Icon\Entities\Icon;
use App\Core\Platform\Icon\Http\Controllers\IconControllers;
use Illuminate\Support\Facades\Route;

Route::prefix('platform/icon')
    ->name('platform.icon.')
    ->group(function () {
        Route::get('list', [IconControllers::class, 'list'])
            ->can('viewAny', Icon::class)
            ->name('list');

        Route::post('fetch', [IconControllers::class, 'fetch'])
            ->can('fetch', Icon::class)
            ->name('fetch');

        Route::get('{icon}/edit', [IconControllers::class, 'edit'])
            ->can('updateKeywords', 'icon')
            ->name('edit');

        Route::post('{icon}/updateKeywords', [IconControllers::class, 'updateKeywords'])
            ->can('updateKeywords', 'icon')
            ->name('update');
    });
