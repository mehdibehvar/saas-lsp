<?php

use App\Core\AutoAction\Http\Controllers\AutoActionController;

Route::prefix('core/action')
    ->name('core.action.')
    ->group(function () {
        Route::post('add', [AutoActionController::class, 'createOrUpdate'])
//            ->can('update', Workflow::class . ',workflow')
            ->name('store');

        Route::post('{action:id}/update', [AutoActionController::class, 'createOrUpdate'])
//            ->can('update', Workflow::class . ',workflow')
            ->name('update');

        Route::post('{action:id}/delete', [AutoActionController::class, 'delete'])
//            ->can('update', Workflow::class . ',workflow')
            ->name('delete');
    });
