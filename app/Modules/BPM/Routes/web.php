<?php

use Illuminate\Support\Facades\Route;
use Modules\BPM\Http\Controllers\Web\Workflow\Front\WorkflowController as FrontWorkflowController;
use Modules\BPM\Http\Controllers\Web\Workflow\Dashboard\WorkflowController as PanelWorkflowController;
use Modules\BPM\Http\Controllers\Web\Workflow\Dashboard\TaskController as PanelTasksController;
use Modules\BPM\Http\Controllers\Web\Workflow\Dashboard\SubTaskController as PanelSubTaskController;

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
//
//    Route::prefix('vars')->group(function () {
//        Route::get('{workflow}', [PanelWorkflowController::class, 'getVars']);
//        Route::post('{workflow}/create', [PanelWorkflowController::class, 'createVar']);
//    });
//});


Route::prefix('bpm/task')->group(function () {
    Route::get('list', function () {
        return app_view('module.bpm.tasks.list');
    })->name('bpm-task-list');
});

Route::prefix('bpm/workflow')->group(function () {
    Route::get('/list', function () {
        return app_view('module.bpm.workflow.list');
    })->name('bpm-workflow-list');
    Route::get('/add', function () {
        return app_view('module.bpm.workflow.form-add');
    })->name('bpm-workflow-add');
    Route::get('/{id}/edit', function () {
        return app_view('module.bpm.workflow.form-edit');
    })->name('bpm-workflow-edit');
});

Route::prefix('bpm')->group(function () {
    Route::get('reports', function () {
        return app_view('module.bpm.reports');
    })->name('bpm-reports');
    Route::get('setting', function () {
        return app_view('module.bpm.setting');
    })->name('bpm-setting');
});
