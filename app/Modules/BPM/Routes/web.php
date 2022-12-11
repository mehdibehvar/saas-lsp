<?php

use Illuminate\Support\Facades\Route;
use Modules\BPM\Http\Controllers\Workflow\WorkflowController;
use Modules\BPM\Http\Controllers\Workflow\TaskController;

//Route::prefix('form')->group(function () {
//    Route::get('links', [FrontWorkflowController::class, 'formLinks']);
//    Route::get('', [FrontWorkflowController::class, 'form']);
//    Route::post('/task/store', [FrontWorkflowController::class, 'store']);
//});
//
//Route::prefix('app/bpm/workflow')->group(function () {
//    Route::prefix('tasks')->group(function () {
//        Route::get('', [PanelTasksController::class, 'myTasks']);
//        Route::post('new-task-action', [PanelTasksController::class, 'newSubTask']);
//        Route::post('{task}/edit', [PanelTasksController::class, 'edit']);
//        Route::post('{task}/new-action', [PanelSubTaskController::class, 'create']);
//        Route::post('{task}/delete', [PanelTasksController::class, 'delete']);
//        Route::post('transfer-tasks', [PanelTasksController::class, 'transferTasks']);
//        Route::post('create-consult-tasks', [PanelTasksController::class, 'createConsultTasks']);
//        Route::post('create-sales-tasks', [PanelTasksController::class, 'createSalesTasks']);
//        Route::post('{task}/save-vars', [PanelTasksController::class, 'saveVars'])->name('bpm.workflow.tasks.vars.save');
//    });
//});

Route::prefix('app/bpm/task')->group(function (){
    Route::get('list', [TaskController::class, 'myTasks'])->name('bpm.task.list');
});

Route::prefix('app/bpm/workflow')->group(function () {
    Route::get('list', [WorkflowController::class, 'list'])->name('bpm.workflow.list');
    Route::get('add', [WorkflowController::class, 'addForm'])->name('bpm.workflow.add-form');
    Route::post('add', [WorkflowController::class, 'save'])->name('bpm.workflow.save');
    Route::get('{workflow:id}/edit', [WorkflowController::class, 'editForm'])->name('bpm.workflow.edit');
    Route::post('{workflow:id}/state', [WorkflowController::class, 'saveWorkflowState'])->name('bpm.workflow.state.save');
});

Route::prefix('app/bpm/vars')->group(function () {
    Route::post('{workflow}/add', [WorkflowController::class, 'addVar'])->name('bpm.workflow.var.save');
});

Route::prefix('app/bpm')->group(function () {
    Route::get('reports', function () {
        return app_view('module.bpm.reports');
    })->name('bpm.reports');
    Route::get('setting', function () {
        return app_view('module.bpm.setting');
    })->name('bpm.setting');
});
