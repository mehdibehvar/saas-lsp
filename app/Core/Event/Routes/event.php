<?php

use App\Core\Event\Entities\Event;
use App\Core\Event\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;

Route::prefix('app/core/event')
    ->middleware(['auth'])
    ->name('core.event.')
    ->group(function () {
        Route::get('list', [EventController::class, 'list'])
            ->can('viewAny', Event::class)
            ->name('list');

        Route::post('fetch', [EventController::class, 'fetch'])
            ->can('fetch', Event::class)
            ->name('fetch');
    });
