<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowExport;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Http\Controllers\CallConflictController;
use App\Core\BPMS\Http\Controllers\EditWorkflowController;
use App\Core\BPMS\Http\Controllers\FollowupController;
use App\Core\BPMS\Http\Controllers\ManualDistributionController;
use App\Core\BPMS\Http\Controllers\TaskController;
use App\Core\BPMS\Http\Controllers\TaskGloballySearchController;
use App\Core\BPMS\Http\Controllers\TaskImporterController;
use App\Core\BPMS\Http\Controllers\TaskModalController;
use App\Core\BPMS\Http\Controllers\WorkflowController;
use App\Core\BPMS\Http\Controllers\WorkflowDistributionPlanController;
use App\Core\BPMS\Http\Controllers\WorkflowExportController;
use App\Core\BPMS\Http\Controllers\WorkflowFailureReasonController;
use App\Core\BPMS\Http\Controllers\WorkflowScreenController;
use App\Core\BPMS\Http\Controllers\WorkflowStateController;
use App\Core\BPMS\Http\Controllers\WorkflowTimelineController;
use App\Core\BPMS\Http\Controllers\WorkflowVariableController;
use Illuminate\Support\Facades\Route;

// Workflow screen:
Route::prefix('core/bpms/workflow')
    ->name('bpms.workflow.')
    ->group(static function (): void {
        Route::get('to-screen', [WorkflowScreenController::class, 'toScreen'])
            ->name('toScreen')
        ;

        Route::get('{workflow:id}/screen', [WorkflowScreenController::class, 'screen'])
            ->can('view', 'workflow')
            ->name('screen')
        ;

        Route::post('{task:id}/task-modal', [TaskModalController::class, 'getModal'])
            ->can('view', Task::class . ',task')
            ->name('followup.modal')
        ;

        Route::post('globally/search', [TaskGloballySearchController::class, 'search'])
            ->can('viewAny', Workflow::class)
            ->name('globallySearch')
        ;

        Route::get('{type}/focus', [WorkflowTimelineController::class, 'timeline'])
            ->name('timeline')
        ;

        Route::get('{workflow}/manual-distribution', [ManualDistributionController::class, 'manualDistributionScreen'])
            ->can('distributionTasks', Workflow::class . ',workflow')
            ->name('manualDistributionScreen')
        ;

        Route::post('{workflow}/manual-distribution', [ManualDistributionController::class, 'manualDistribution'])
            ->can('distributionTasks', Workflow::class . ',workflow')
            ->name('manualDistribution')
        ;
    })
;

// Task routes:
Route::prefix('core/bpms/workflow')
    ->name('bpms.workflow.')
    ->group(static function (): void {
        Route::get('{workflow:id}/task/get-available-owners', [TaskController::class, 'getAvailableOwners'])
            ->can('create', Task::class)
            ->name('task.available.owners')
        ;

        Route::post('{workflow:id}/task/update-form', [TaskController::class, 'updateTaskForm'])
            ->can('create', Task::class)
            ->name('task.updateForm')
        ;

        Route::post('{workflow:id}/task/add', [TaskController::class, 'create'])
            ->can('create', Task::class)
            ->name('task.store')
        ;

        Route::post('{workflow:id}/task/{task:id}/edit', [TaskController::class, 'update'])
            ->can('update', Task::class . ',task')
            ->name('task.update')
        ;

        Route::post('{workflow:id}/validate-call-conflict', [CallConflictController::class, 'validate'])
            ->can('create', Task::class)
            ->name('task.validate-call-conflict')
        ;

        Route::delete('task/{task:id}/delete', [TaskController::class, 'delete'])
            ->can('delete', Task::class . ',task')
            ->name('task.delete')
        ;

        Route::patch('{workflow:id}/import/tasks', [TaskImporterController::class, 'import'])
            ->can('canInsertTasks', 'workflow')
            ->name('insert.tasks')
        ;
    })
;

// Followup route
Route::prefix('core/bpms/workflow/{task:id}/followup')
    ->name('bpms.workflow.followup.')
    ->group(static function (): void {
        Route::post('add', [FollowupController::class, 'create'])
            ->can('create', Followup::class)
            ->name('store')
        ;

        Route::post('coupon', [FollowupController::class, 'coupon'])
            ->can('create', Followup::class)
            ->name('coupon')
        ;

        Route::post('send-message', [FollowupController::class, 'sendMessage'])
            ->can('create', Followup::class)
            ->name('sendMessage')
        ;
    })
;

// Workflow management routes:
Route::prefix('core/bpms/workflow')
    ->name('bpms.workflow.')
    ->group(static function (): void {
        Route::get('list', [WorkflowController::class, 'list'])
            ->can('viewAny', Workflow::class)
            ->name('list')
        ;

        Route::view('add', 'modules.bpms.workflow.form')
            ->can('create', Workflow::class)
            ->name('add')
        ;

        Route::post('add', [WorkflowController::class, 'create'])
            ->can('create', Workflow::class)
            ->name('store')
        ;

        Route::get('{workflow:id}/edit', [EditWorkflowController::class, 'edit'])
            ->can('update', 'workflow')
            ->name('edit')
        ;

        Route::post('{workflow:id}/edit', [WorkflowController::class, 'update'])
            ->can('update', 'workflow')
            ->name('update')
        ;

        Route::post('{workflow:id}/delete', [WorkflowController::class, 'delete'])
            ->can('delete', 'workflow')
            ->name('delete')
        ;

        Route::post('{workflow:id}/toggle-default', [WorkflowController::class, 'toggleDefault'])
            ->can('update', 'workflow')
            ->name('toggleDefault')
        ;
    })
;

// Workflow variables routes:
Route::prefix('core/bpms/variable/{workflow:id}')
    ->name('bpms.variable.')
    ->group(static function (): void {
        Route::post('add', [WorkflowVariableController::class, 'create'])
            ->can('update', Workflow::class . ',workflow')
            ->name('store')
        ;

        Route::post('{variable:id}/edit', [WorkflowVariableController::class, 'update'])
            ->can('update', Workflow::class . ',workflow')
            ->name('update')
        ;

        Route::post('{variable:id}/delete', [WorkflowVariableController::class, 'delete'])
            ->can('update', Workflow::class . ',workflow')
            ->name('delete')
        ;
    })
;

// Workflow states routes
Route::prefix('core/bpms/state/{workflow:id}')
    ->name('bpms.state.')
    ->group(static function (): void {
        Route::post('add', [WorkflowStateController::class, 'create'])
            ->can('update', Workflow::class . ',workflow')
            ->name('store')
        ;

        Route::post('{state:id}/edit', [WorkflowStateController::class, 'update'])
            ->can('update', Workflow::class . ',workflow')
            ->name('update')
        ;

        Route::post('{state:id}/delete', [WorkflowStateController::class, 'delete'])
            ->can('update', Workflow::class . ',workflow')
            ->name('delete')
        ;

        Route::post('{state:id}/toggle', [WorkflowStateController::class, 'toggle'])
            ->can('update', Workflow::class . ',workflow')
            ->name('toggle')
        ;
    })
;

// Workflow distribution routes
Route::prefix('core/bpms/distribution/{workflow:id}')
    ->name('bpms.distributionPlan.')
    ->group(static function (): void {
        Route::post('store', [WorkflowDistributionPlanController::class, 'store'])
            ->can('update', Workflow::class . ',workflow')
            ->name('store')
        ;
    })
;

Route::prefix('core/bpms/state/{state:id}')
    ->name('bpms.state.action.')
    ->group(static function (): void {
        Route::post('action/updateForm', [WorkflowStateController::class, 'updateActionForm'])
            ->can('updateActionForm', WorkflowState::class . ',state')
            ->name('updateForm')
        ;
    })
;

// Failure reason routes:
Route::prefix('core/bpms/failure-reason/{workflow:id}')
    ->name('bpms.failureReason.')
    ->group(static function (): void {
        Route::post('add', [WorkflowFailureReasonController::class, 'createOrUpdate'])
            ->can('update', Workflow::class . ',workflow')
            ->name('store')
        ;

        Route::post('{failureReason:id}/edit', [WorkflowFailureReasonController::class, 'createOrUpdate'])
            ->can('update', Workflow::class . ',workflow')
            ->name('update')
        ;

        Route::post('{failureReason:id}/delete', [WorkflowFailureReasonController::class, 'delete'])
            ->can('update', Workflow::class . ',workflow')
            ->name('delete')
        ;
    })
;

Route::prefix('core/bpms/workflow-export/')
    ->name('bpms.workflowExport.')
    ->group(static function (): void {
        Route::get('{workflow}', [WorkflowExportController::class, 'index'])
            ->can('workflowExport', Workflow::class . ',workflow')
            ->name('index');

        Route::get('{workflowExport}/download', [WorkflowExportController::class, 'download'])
            ->can('download', WorkflowExport::class . ',workflowExport')
            ->name('download');
    });
