<?php

use App\Core\BPMS\Http\Controllers\API\TaskFormBuilderController;
use Illuminate\Support\Facades\Route;

Route::prefix('workflow')
    ->group(function () {
        Route::post('{workflow:name_en}/form', [TaskFormBuilderController::class, 'prepareForm']);

        Route::post('{workflow:name_en}/store', [TaskFormBuilderController::class, 'store']);
    });
