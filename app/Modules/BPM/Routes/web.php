<?php

use Illuminate\Support\Facades\Route;
use App\Modules\BPM\Http\Controllers\WorkflowController;
use App\Modules\BPM\Http\Controllers\TaskController;
use App\Modules\BPM\Http\Controllers\ReportController;
use App\Modules\BPM\Http\Controllers\SettingController;
use App\Modules\BPM\Http\Controllers\SubTaskController;
use App\Modules\BPM\Http\Controllers\WorkflowStateController;

Route::prefix('app/bpm/task')->middleware('auth')->group(function () {
    Route::get('list', [TaskController::class, 'myTasks'])->name('bpm.task.list');
    Route::post('create', [TaskController::class, 'create'])->name('bpm.task.create');
    Route::post('{task}/update', [TaskController::class, 'update'])->name('bpm.task.update');
    Route::delete('{task}/delete', [TaskController::class, 'delete'])->name('bpm.task.delete');
    Route::get('{task}/change-state/{workflowState}', [TaskController::class, 'changeTaskState'])->name('bpm.task.change-state');
});

Route::prefix('app/bpm/sub-task')->middleware('auth')->group(function () {
    Route::post('{task:id}/add', [SubTaskController::class, 'create'])->name('bpm.sub-task.save');
});

Route::prefix('app/bpm/workflow')->middleware('auth')->group(function () {
    Route::get('list', [WorkflowController::class, 'list'])->name('bpm.workflow.list');
    Route::get('add', [WorkflowController::class, 'addForm'])->name('bpm.workflow.add-form');
    Route::match(['put', 'post'],'add', [WorkflowController::class, 'createOrUpdate'])->name('bpm.workflow.save');
    Route::get('{workflow:id}/edit', [WorkflowController::class, 'editForm'])->name('bpm.workflow.edit');
    Route::get('{workflow:id}/report', [ReportController::class, 'getReport'])->name('bpm.workflow.report');
    Route::post('{workflow:id}/report', [ReportController::class, 'save'])->name('bpm.workflow.report.save');
});

Route::prefix('app/bpm/workflow-state')->middleware('auth')->group(function () {
    Route::get('{workflowState:id}', [WorkflowStateController::class, 'show'])->name('bpm.workflow.state.show');
    Route::post('{workflow:id}/state', [WorkflowStateController::class, 'save'])->name('bpm.workflow.state.save');
    Route::get('{workflowState:id}/add-action', [WorkflowStateController::class, 'addAction'])->name('bpm.workflow.state.action.save');
});

Route::prefix('app/bpm/vars')->middleware('auth')->group(function () {
    Route::post('{workflow:id}/add', [WorkflowController::class, 'addVar'])->name('bpm.workflow.var.save');
});

Route::prefix('app/bpm')->middleware('auth')->group(function () {
    Route::get('reports', [ReportController::class, 'index'])->name('bpm.reports');
    Route::get('setting', [SettingController::class, 'index'])->name('bpm.setting');
});
