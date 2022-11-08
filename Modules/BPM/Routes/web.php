<?php

use Illuminate\Support\Facades\Route;
use Modules\BPM\Http\Controllers\Web\Workflow\Front\WorkflowController as FrontWorkflowController;
use Modules\BPM\Http\Controllers\Web\Workflow\Dashboard\TasksController as PanelTasksController;
use Modules\BPM\Http\Controllers\Web\Workflow\Dashboard\ActionsController as PanelActionsController;

Route::prefix('form')->group(function (){
    Route::get('links', [FrontWorkflowController::class, 'formLinks']);
    Route::get('', [FrontWorkflowController::class, 'form']);
    Route::post('/task/store', [FrontWorkflowController::class, 'store']);
});

Route::prefix('app/bpm/workflow')->group(function (){
    Route::get('tasks', [PanelTasksController::class, 'myTasks']);
    Route::post('new-task-action', [PanelTasksController::class, 'newTaskAction']);
    Route::post('task/{task}/edit', [PanelTasksController::class, 'edit']);
    Route::post('task/{task}/new-action', [PanelActionsController::class, 'newAction']);
    Route::post('task/{task}/delete', [PanelTasksController::class, 'delete']);
    Route::post('transfer-tasks', [PanelTasksController::class, 'transferTasks']);
    Route::post('create-consult-tasks', [PanelTasksController::class, 'createConsultTasks']);
    Route::post('create-sales-tasks', [PanelTasksController::class, 'createSalesTasks']);
});
