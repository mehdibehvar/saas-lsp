<?php

use App\Core\BPMS\Http\Controllers\API\ConsultationFormController;
use Illuminate\Support\Facades\Route;

Route::prefix('form')
    ->group(function () {
        Route::post('{workflow:slug}', [ConsultationFormController::class, 'store']);
    });
