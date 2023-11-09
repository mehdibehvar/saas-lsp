<?php

use App\Core\AutoAction\Entities\AutoAction;
use App\Core\AutoAction\Http\Controllers\AutoActionController;
use Illuminate\Support\Facades\Route;

Route::prefix('core/action')
    ->name('core.action.')
    ->group(function () {
        Route::post('add', [AutoActionController::class, 'createOrUpdate'])
            ->can('create', AutoAction::class)
            ->name('store');

        Route::post('{action:id}/update', [AutoActionController::class, 'createOrUpdate'])
            ->can('update', 'action')
            ->name('update');

        Route::post('{action:id}/delete', [AutoActionController::class, 'delete'])
            ->can('delete', 'action')
            ->name('delete');
    });
