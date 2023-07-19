<?php

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Http\Controllers\WorkflowController;

Route::prefix('core/bpms/workflow')
    ->name('bpms.workflow.')
    ->group(function () {
        Route::get('list', [WorkflowController::class, 'list'])
            ->can('viewAny', Workflow::class)
            ->name('list');

        Route::get('add', [WorkflowController::class, 'add'])
            ->can('create', Workflow::class)
            ->name('add');

        Route::post('add', [WorkflowController::class, 'createOrUpdate'])
            ->can('create', Workflow::class)
            ->name('store');

        Route::get('{workflow:id}/edit', [WorkflowController::class, 'edit'])
            ->can('update', 'workflow')
            ->name('edit');

        Route::post('{workflow:id}/edit', [WorkflowController::class, 'createOrUpdate'])
            ->can('update', 'workflow')
            ->name('update');

        Route::post('{workflow:id}/variables', [WorkflowController::class, 'storeVariables'])
            ->can('update', 'workflow')
            ->name('variables');

        Route::post('{workflow:id}/states', [WorkflowController::class, 'storeStates'])
            ->can('update', 'workflow')
            ->name('states');

        Route::post('{workflow:id}/delete', [WorkflowController::class, 'delete'])
            ->can('delete', 'workflow')
            ->name('delete');
    });
