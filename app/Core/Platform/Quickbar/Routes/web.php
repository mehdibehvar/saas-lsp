<?php

use App\Core\Platform\Quickbar\Entities\QuickbarLink;
use App\Core\Platform\Quickbar\Http\Controllers\QuickbarControllers;
use Illuminate\Support\Facades\Route;

Route::prefix('platform/quickbar')
    ->name('platform.quickbar.')
    ->group(function () {
        Route::get('list', [QuickbarControllers::class, 'list'])
            ->can('viewAny', QuickbarLink::class)
            ->name('list');

        Route::post('add', [QuickbarControllers::class, 'createOrUpdate'])
            ->can('create', QuickbarLink::class)
            ->name('store');

        Route::post('{quickbarLink}/update', [QuickbarControllers::class, 'createOrUpdate'])
            ->can('update', 'quickbarLink')
            ->name('update');

        Route::post('{quickbarLink}/toggleStatus', [QuickbarControllers::class, 'toggleStatus'])
            ->can('update', 'quickbarLink')
            ->name('toggleStatus');

        Route::post('{quickbarLink}/delete', [QuickbarControllers::class, 'delete'])
            ->can('delete', 'quickbarLink')
            ->name('delete');
    });
