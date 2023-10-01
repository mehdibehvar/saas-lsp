<?php

use App\Core\BPMS\Http\Controllers\API\TaskFormBuilderController;
use Illuminate\Support\Facades\Route;

Route::prefix('form')
    ->group(function () {
        Route::post('{workflow:slug}', [TaskFormBuilderController::class, 'store']);
    });
