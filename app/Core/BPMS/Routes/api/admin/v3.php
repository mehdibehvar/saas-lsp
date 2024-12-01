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

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Http\Controllers\API\V3\Admin\FailureReasonController;
use App\Core\BPMS\Http\Controllers\API\V3\Admin\FollowupController;
use App\Core\BPMS\Http\Controllers\API\V3\Admin\ManualBulkActionController;
use App\Core\BPMS\Http\Controllers\API\V3\Admin\TaskController;
use App\Core\BPMS\Http\Controllers\API\V3\Admin\WorkflowController;
use App\Core\BPMS\Http\Controllers\API\V3\Admin\WorkflowStateController;
use App\Core\BPMS\Http\Controllers\API\V3\Admin\WorkflowVariableController;
use Illuminate\Support\Facades\Route;

Route::prefix('failure-reason')->name('failure-reason.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [FailureReasonController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [FailureReasonController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [FailureReasonController::class, 'show'])->name('show');
    Route::patch('/{id}', [FailureReasonController::class, 'signal'])->name('signal');
    Route::post('/', [FailureReasonController::class, 'store'])->name('store');
    Route::put('/{id}', [FailureReasonController::class, 'update'])->name('update');
    Route::delete('/{id}', [FailureReasonController::class, 'delete'])->name('delete');
});
Route::prefix('followup')->name('followup.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [FollowupController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [FollowupController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [FollowupController::class, 'show'])->name('show');
    Route::patch('/{id}', [FollowupController::class, 'signal'])->name('signal');
    Route::post('/', [FollowupController::class, 'store'])->name('store');
    Route::put('/{id}', [FollowupController::class, 'update'])->name('update');
    Route::delete('/{id}', [FollowupController::class, 'delete'])->name('delete');
});
Route::prefix('workflow')->name('workflow.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [WorkflowController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [WorkflowController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [WorkflowController::class, 'show'])->name('show');
    Route::patch('/{id}', [WorkflowController::class, 'signal'])->name('signal');
    Route::post('/', [WorkflowController::class, 'store'])->name('store');
    Route::put('/{id}', [WorkflowController::class, 'update'])->name('update');
    Route::delete('/{id}', [WorkflowController::class, 'delete'])->name('delete');

    Route::post('{workflow:id}/task-assignment-guard', [WorkflowController::class, 'taskAssignmentGuard'])
        ->can('create', Task::class)
        ->name('task.assignment.guard')
    ;
});
Route::prefix('task')->name('task.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [TaskController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [TaskController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [TaskController::class, 'show'])->name('show');
    Route::patch('/{id}', [TaskController::class, 'signal'])->name('signal');
    Route::post('/', [TaskController::class, 'store'])->name('store');
    Route::put('/{id}', [TaskController::class, 'update'])->name('update');
    Route::delete('/{id}', [TaskController::class, 'delete'])->name('delete');

    Route::patch('{workflow:id}/import/tasks', [TaskController::class, 'import'])
        ->can('canImportTasks', 'workflow')
        ->name('import')
    ;
});

Route::prefix('workflow-variable')->name('workflow-variable.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [WorkflowVariableController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [WorkflowVariableController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [WorkflowVariableController::class, 'show'])->name('show');
    Route::patch('/{id}', [WorkflowVariableController::class, 'signal'])->name('signal');
    Route::post('/', [WorkflowVariableController::class, 'store'])->name('store');
    Route::put('/{id}', [WorkflowVariableController::class, 'update'])->name('update');
    Route::delete('/{id}', [WorkflowVariableController::class, 'delete'])->name('delete');
});
Route::prefix('workflow-state')->name('workflow-state.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [WorkflowStateController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [WorkflowStateController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [WorkflowStateController::class, 'show'])->name('show');
    Route::patch('/{id}', [WorkflowStateController::class, 'signal'])->name('signal');
    Route::post('/', [WorkflowStateController::class, 'store'])->name('store');
    Route::put('/{id}', [WorkflowStateController::class, 'update'])->name('update');
    Route::delete('/{id}', [WorkflowStateController::class, 'delete'])->name('delete');
});
Route::prefix('manual-bulk-action')->name('manual-bulk-action.')->middleware('auth:api')->group(static function (): void {
    Route::post('/count', [ManualBulkActionController::class, 'count'])->name('count');
    Route::post('/store', [ManualBulkActionController::class, 'store'])->name('store');
});
