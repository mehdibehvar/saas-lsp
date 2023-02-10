<?php

use App\Core\EntityCustomTypes\Entities\EntityCustomType;
use App\Core\EntityCustomTypes\Http\Controllers\EntityCustomTypeController;
use Illuminate\Support\Facades\Route;

Route::prefix('app/core/entity-custom-types')
    ->middleware('auth')
    ->name('core.entityCustomTypes.')
    ->group(function () {
        Route::get('list', [EntityCustomTypeController::class, 'list'])
            ->can('viewAny', EntityCustomType::class)
            ->name('list');

        Route::get('add', [EntityCustomTypeController::class, 'add'])
            ->can('create', EntityCustomType::class)
            ->name('add');

        Route::post('add', [EntityCustomTypeController::class, 'createOrUpdate'])
            ->can('create', EntityCustomType::class)
            ->name('store');

        Route::get('edit/{entityCustomType}', [EntityCustomTypeController::class, 'edit'])
            ->can('update', 'entityCustomType')
            ->name('edit');

        Route::post('update/{entityCustomType}', [EntityCustomTypeController::class, 'createOrUpdate'])
            ->can('update', 'entityCustomType')
            ->name('update');

        Route::post('delete/{entityCustomType}', [EntityCustomTypeController::class, 'delete'])
            ->can('delete', 'entityCustomType')
            ->name('delete');
    });
