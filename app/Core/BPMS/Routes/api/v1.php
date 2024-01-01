<?php

use App\Core\BPMS\Http\Controllers\API\WorkflowFormController;
use Illuminate\Support\Facades\Route;

Route::prefix('workflow')
    ->name('api.workflow')
    ->group(function () {
        Route::get('{workflow:name_en}/form', [WorkflowFormController::class, 'prepareForm']);

        Route::post('{workflow:name_en}/store', [WorkflowFormController::class, 'store'])
            ->name('form.store');
    });
