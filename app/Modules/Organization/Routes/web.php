<?php

use App\Modules\Organization\Entities\Organization;
use App\Modules\Organization\Http\Controllers\OrganizationController;
use Illuminate\Support\Facades\Route;

Route::prefix('app/organization')
    ->middleware('auth')
    ->name('app.organization.')
    ->group(function () {
        Route::get('list', [OrganizationController::class, 'list'])
            ->can('viewAny', Organization::class)
            ->name('list');

        Route::get('add', [OrganizationController::class, 'add'])
            ->can('create', Organization::class)
            ->name('add');

        Route::post('add', [OrganizationController::class, 'createOrUpdate'])
            ->can('create', Organization::class)
            ->name('store');

        Route::get('{organization}/edit', [OrganizationController::class, 'edit'])
            ->can('update', 'organization')
            ->name('edit');

        Route::post('{organization}/edit', [OrganizationController::class, 'createOrUpdate'])
            ->can('update', 'organization')
            ->name('update');

        Route::post('{organization}/delete', [OrganizationController::class, 'delete'])
            ->can('delete', 'organization')
            ->name('delete');

        Route::get('{organization}/resources', [OrganizationController::class, 'resources'])
            ->can('resources', 'organization')
            ->name('resource.list');

        Route::get('{organization}/{organizationResource}/delete', [OrganizationController::class, 'deleteResource'])
            ->can('deleteResource', 'organization')
            ->name('resource.delete');
    });
