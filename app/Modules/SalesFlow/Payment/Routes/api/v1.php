<?php

use App\Modules\SalesFlow\Payment\Http\Controllers\API\PaymentController;
use Illuminate\Support\Facades\Route;

Route::prefix('payment')
    ->middleware('auth:sanctum')
    ->name('salesflow.payment.')
    ->group(function () {
        // Request to gateway
        Route::post('request/{cart}', [PaymentController::class, 'payRequest'])
            ->name('request');

        // Response Gateway
        Route::post('response/{payment}', [PaymentController::class, 'payResponse'])
            ->name('response');
    });
