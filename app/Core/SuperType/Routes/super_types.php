<?php

use App\Core\SuperType\Entities\SuperType;
use App\Core\SuperType\Http\Controllers\SuperTypeController;
use Illuminate\Support\Facades\Route;

Route::prefix('core/super-types')
    ->name('core.superTypes.')
    ->group(function () {
        Route::get('list', [SuperTypeController::class, 'list'])
            ->can('viewAny', SuperType::class)
            ->name('list');

        Route::get('add', [SuperTypeController::class, 'add'])
            ->can('create', SuperType::class)
            ->name('add');

        Route::post('add', [SuperTypeController::class, 'createOrUpdate'])
            ->can('create', SuperType::class)
            ->name('store');

        Route::get('edit/{superType}', [SuperTypeController::class, 'edit'])
            ->can('update', 'superType')
            ->name('edit');

        Route::post('update/{superType}', [SuperTypeController::class, 'createOrUpdate'])
            ->can('update', 'superType')
            ->name('update');

        Route::post('delete/{superType}', [SuperTypeController::class, 'delete'])
            ->can('delete', 'superType')
            ->name('delete');
    });
