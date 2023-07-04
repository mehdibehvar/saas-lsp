<?php

use App\Core\BPMS\Shared\Http\Controllers\SubTaskController;
use App\Core\BPMS\Shared\Http\Controllers\TaskController;
use App\Core\BPMS\Shared\Http\Controllers\WorkflowController;
use Illuminate\Support\Facades\Route;
use App\Core\BPMS\Shared\Http\Controllers\ReportController;
use App\Core\BPMS\Shared\Http\Controllers\SettingController;
use App\Core\BPMS\Shared\Http\Controllers\WorkflowStateController;

Route::prefix('core/bpms/task')->group(function () {
    Route::get('list', [TaskController::class, 'myTasks'])->name('bpms.task.list');
    Route::post('create', [TaskController::class, 'create'])->name('bpms.task.create');
    Route::post('{task}/update', [TaskController::class, 'update'])->name('bpms.task.update');
    Route::delete('{task}/delete', [TaskController::class, 'delete'])->name('bpms.task.delete');
    Route::get('{task}/change-state/{workflowState}', [TaskController::class, 'changeTaskState'])->name('bpms.task.change-state');
});

Route::prefix('core/bpms/sub-task')->group(function () {
    Route::post('{task:id}/add', [SubTaskController::class, 'create'])->name('bpms.sub-task.save');
});

Route::prefix('core/bpms/workflow')->group(function () {
    Route::get('list', [WorkflowController::class, 'list'])->name('bpms.workflow.list');
    Route::get('add', [WorkflowController::class, 'addForm'])->name('bpms.workflow.add-form');
    Route::match(['put', 'post'],'add', [WorkflowController::class, 'createOrUpdate'])->name('bpms.workflow.save');
    Route::get('{workflow:id}/edit', [WorkflowController::class, 'editForm'])->name('bpms.workflow.edit');
    Route::get('{workflow:id}/report', [ReportController::class, 'getReport'])->name('bpms.workflow.report');
    Route::post('{workflow:id}/report', [ReportController::class, 'save'])->name('bpms.workflow.report.save');
});

Route::prefix('core/bpms/workflow-state')->group(function () {
    Route::get('{workflowState:id}', [WorkflowStateController::class, 'show'])->name('bpms.workflow.state.show');
    Route::post('{workflow:id}/state', [WorkflowStateController::class, 'save'])->name('bpms.workflow.state.save');
    Route::get('{workflowState:id}/add-action', [WorkflowStateController::class, 'addAction'])->name('bpms.workflow.state.action.save');
});

Route::prefix('core/bpms/vars')->group(function () {
    Route::post('{workflow:id}/add', [WorkflowController::class, 'addVar'])->name('bpms.workflow.var.save');
});

Route::prefix('core/bpms')->group(function () {
    Route::get('reports', [ReportController::class, 'index'])->name('bpms.reports');
    Route::get('setting', [SettingController::class, 'index'])->name('bpms.setting');
});
