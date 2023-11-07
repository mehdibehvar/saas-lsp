<?php

use App\Core\AutoAction\Http\Controllers\AutoActionController;
use Illuminate\Support\Facades\Route;

// TODO: add policy for auto actions.
Route::prefix('core/action')
    ->name('core.action.')
    ->group(function () {
        Route::post('add', [AutoActionController::class, 'createOrUpdate'])
            ->name('store');

        Route::post('{action:id}/update', [AutoActionController::class, 'createOrUpdate'])
            ->name('update');

        Route::post('{action:id}/delete', [AutoActionController::class, 'delete'])
            ->name('delete');
    });
