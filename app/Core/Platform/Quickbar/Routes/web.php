<?php

use App\Core\Platform\Quickbar\Entities\QuickbarLink;
use App\Core\Platform\Quickbar\Http\Controllers\QuickbarLinkControllers;
use Illuminate\Support\Facades\Route;

Route::prefix('platform/quickbar')
    ->name('platform.quickbar.')
    ->group(function () {
        Route::get('list', [QuickbarLinkControllers::class, 'list'])
            ->can('viewAny', QuickbarLink::class)
            ->name('list');

        Route::get('menu-for-select', [QuickbarLinkControllers::class, 'menuForSelect'])
            ->can('viewAny', QuickbarLink::class)
            ->name('menuForSelect');

        Route::post('add', [QuickbarLinkControllers::class, 'createOrUpdate'])
            ->can('create', QuickbarLink::class)
            ->name('store');

        Route::post('{quickbarLink}/update', [QuickbarLinkControllers::class, 'createOrUpdate'])
            ->can('update', 'quickbarLink')
            ->name('update');

        Route::post('{quickbarLink}/toggleStatus', [QuickbarLinkControllers::class, 'toggleStatus'])
            ->can('update', 'quickbarLink')
            ->name('toggleStatus');

        Route::post('{quickbarLink}/delete', [QuickbarLinkControllers::class, 'delete'])
            ->can('delete', 'quickbarLink')
            ->name('delete');
    });
