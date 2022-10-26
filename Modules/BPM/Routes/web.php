<?php

use Illuminate\Support\Facades\Route;
use Modules\BPM\Http\Controllers\Web\Workflow\Front\WorkflowController as FrontWorkflowController;
use Modules\BPM\Http\Controllers\Web\Workflow\Dashboard\WorkflowController as PanelWorkflowController;

Route::prefix('form')->group(function (){
    Route::get('links', [FrontWorkflowController::class, 'formLinks']);
    Route::get('', [FrontWorkflowController::class, 'form']);
    Route::post('/task/store', [FrontWorkflowController::class, 'store']);
});

Route::prefix('app/bpm/workflow')->group(function (){
    Route::get('tasks', [PanelWorkflowController::class, 'myTasks']);
    Route::post('new-task-action', [PanelWorkflowController::class, 'newTaskAction']);
    Route::post('task/{task}/edit', [PanelWorkflowController::class, 'edit']);
    Route::post('task/{task}/new-action', [PanelWorkflowController::class, 'newAction']);
    Route::post('task/{task}/delete', [PanelWorkflowController::class, 'delete']);
    Route::post('transfer-tasks', [PanelWorkflowController::class, 'transferTasks']);
    Route::post('create-consult-tasks', [PanelWorkflowController::class, 'createConsultTasks']);
    Route::post('create-sales-tasks', [PanelWorkflowController::class, 'createSalesTasks']);
    Route::post('task-modal', [PanelWorkflowController::class, 'taskModal']);
});
