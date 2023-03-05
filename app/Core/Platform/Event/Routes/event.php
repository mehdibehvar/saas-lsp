<?php

use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;

Route::prefix('app/platform/event')
    ->middleware(['auth'])
    ->name('platform.event.')
    ->group(function () {
        Route::get('list', [EventController::class, 'list'])
            ->can('viewAny', Event::class)
            ->name('list');

        Route::post('fetch', [EventController::class, 'fetch'])
            ->can('fetch', Event::class)
            ->name('fetch');
    });
