<?php

use App\Core\BPMS\Http\Controllers\API\V3\Client\FailureReasonController;
use App\Core\BPMS\Http\Controllers\API\V3\Client\FollowupController;
use App\Core\BPMS\Http\Controllers\API\V3\Client\WorkflowController;
use App\Core\BPMS\Http\Controllers\API\V3\Client\TaskController;
use App\Core\BPMS\Http\Controllers\API\V3\Client\WorkflowVariableController;
use App\Core\BPMS\Http\Controllers\API\V3\Client\WorkflowStateController;
use Illuminate\Support\Facades\Route;

Route::prefix('failure-reason')->name('failure-reason.')->group(function () {
    Route::get('/', [FailureReasonController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [FailureReasonController::class, 'show'])->name('show');
    Route::patch('/{id}', [FailureReasonController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('followup')->name('followup.')->group(function () {
    Route::get('/', [FollowupController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [FollowupController::class, 'show'])->name('show');
    Route::patch('/{id}', [FollowupController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('workflow')->name('workflow.')->group(function () {
    Route::get('/', [WorkflowController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [WorkflowController::class, 'show'])->name('show');
    Route::patch('/{id}', [WorkflowController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('task')->name('task.')->group(function () {
    Route::get('/', [TaskController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [TaskController::class, 'show'])->name('show');
    Route::patch('/{id}', [TaskController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('workflow-variable')->name('workflow-variable.')->group(function () {
    Route::get('/', [WorkflowVariableController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [WorkflowVariableController::class, 'show'])->name('show');
    Route::patch('/{id}', [WorkflowVariableController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('workflow-state')->name('workflow-state.')->group(function () {
    Route::get('/', [WorkflowStateController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [WorkflowStateController::class, 'show'])->name('show');
    Route::patch('/{id}', [WorkflowStateController::class, 'signal'])->name('signal')->middleware('auth:api');
});