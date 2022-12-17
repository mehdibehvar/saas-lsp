<?php

use Illuminate\Support\Facades\Route;
use Modules\BPM\Http\Controllers\WorkflowController;
use Modules\BPM\Http\Controllers\TaskController;
use Modules\BPM\Http\Controllers\ReportController;
use Modules\BPM\Http\Controllers\SettingController;
use Modules\BPM\Http\Controllers\SubTaskController;
//Route::prefix('form')->group(function () {
//    Route::get('links', [FrontWorkflowController::class, 'formLinks']);
//    Route::get('', [FrontWorkflowController::class, 'form']);
//    Route::post('/task/store', [FrontWorkflowController::class, 'store']);
//});
//
//Route::prefix('app/bpm/workflow')->group(function () {
//    Route::prefix('tasks')->group(function () {
//        Route::post('transfer-tasks', [PanelTasksController::class, 'transferTasks']);
//    });
//});

Route::prefix('app/bpm/task')->middleware('auth')->group(function () {
    Route::get('list', [TaskController::class, 'myTasks'])->name('bpm.task.list');
    Route::post('{task}/update', [TaskController::class, 'update'])->name('bpm.task.update');
});

Route::prefix('app/bpm/sub-task')->middleware('auth')->group(function () {
    Route::post('add', [SubTaskController::class, 'create'])->name('bpm.sub-task.save');
});

Route::prefix('app/bpm/workflow')->middleware('auth')->group(function () {
    Route::get('list', [WorkflowController::class, 'list'])->name('bpm.workflow.list');
    Route::get('add', [WorkflowController::class, 'addForm'])->name('bpm.workflow.add-form');
    Route::post('add', [WorkflowController::class, 'save'])->name('bpm.workflow.save');
    Route::get('{workflow:id}/edit', [WorkflowController::class, 'editForm'])->name('bpm.workflow.edit');
    Route::post('{workflow:id}/state', [WorkflowController::class, 'saveWorkflowState'])->name('bpm.workflow.state.save');
});

Route::prefix('app/bpm/vars')->middleware('auth')->group(function () {
    Route::post('{workflow}/add', [WorkflowController::class, 'addVar'])->name('bpm.workflow.var.save');
});

Route::prefix('app/bpm')->middleware('auth')->group(function () {
    Route::get('reports', [ReportController::class, 'index'])->name('bpm.reports');
    Route::get('setting', [SettingController::class, 'index'])->name('bpm.setting');
});
