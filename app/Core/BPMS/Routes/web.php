<?php

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Http\Controllers\WorkflowController;
use App\Core\BPMS\Http\Controllers\WorkflowStateController;
use App\Core\BPMS\Http\Controllers\WorkflowVariableController;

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

        Route::post('{workflow:id}/delete', [WorkflowController::class, 'delete'])
            ->can('delete', 'workflow')
            ->name('delete');
    });

Route::prefix('core/bpms/variable/{workflow:id}')
    ->name('bpms.variable.')
    ->group(function () {
        Route::post('add', [WorkflowVariableController::class, 'createOrUpdate'])
            ->can('update', Workflow::class . ',workflow')
            ->name('store');

        Route::post('{variable:id}/edit', [WorkflowVariableController::class, 'createOrUpdate'])
            ->can('update', Workflow::class . ',workflow')
            ->name('update');

        Route::post('{variable:id}/delete', [WorkflowVariableController::class, 'delete'])
            ->can('update', Workflow::class . ',workflow')
            ->name('delete');
    });

Route::prefix('core/bpms/state/{workflow:id}')
    ->name('bpms.state.')
    ->group(function () {
        Route::post('add', [WorkflowStateController::class, 'createOrUpdate'])
            ->can('update', Workflow::class . ',workflow')
            ->name('store');

        Route::post('{state:id}/edit', [WorkflowStateController::class, 'createOrUpdate'])
            ->can('update', Workflow::class . ',workflow')
            ->name('update');

        Route::post('{state:id}/delete', [WorkflowStateController::class, 'delete'])
            ->can('update', Workflow::class . ',workflow')
            ->name('delete');

        Route::post('{state:id}/toggle', [WorkflowStateController::class, 'toggle'])
            ->can('update', Workflow::class . ',workflow')
            ->name('toggle');
    });
