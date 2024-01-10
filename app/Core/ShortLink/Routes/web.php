<?php

use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Http\Controllers\ShortLinkController;
use App\Core\ShortLink\Http\Controllers\ShortLinkStatsController;
use Illuminate\Support\Facades\Route;

Route::prefix('core/shortlink')
    ->name('core.shortlink.')
    ->group(function () {
        Route::get('list', [ShortLinkController::class, 'list'])
            ->can('viewAny', ShortLink::class)
            ->name('list');

        Route::post('add', [ShortLinkController::class, 'createOrUpdate'])
            ->can('create', ShortLink::class)
            ->name('store');

        Route::put('update/{shortLink}', [ShortLinkController::class, 'createOrUpdate'])
            ->can('update', 'shortLink')
            ->name('update');

        Route::delete('delete/{shortLink}', [ShortLinkController::class, 'delete'])
            ->can('delete', 'shortLink')
            ->name('delete');

        Route::get('domains', [ShortLinkController::class, 'getDomainsForSelect'])
            ->can('viewAny', ShortLink::class)
            ->name('domains');

        Route::get('stats/{shortLink}', [ShortLinkStatsController::class, 'stats'])
            ->can('view', 'shortLink')
            ->name('stats');
    });
