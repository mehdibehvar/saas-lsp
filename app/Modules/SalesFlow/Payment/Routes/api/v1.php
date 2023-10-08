<?php

use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Http\Controllers\API\PaymentController;
use Illuminate\Support\Facades\Route;

Route::prefix('payment')
    ->middleware('auth:sanctum')
    ->name('salesflow.payment.')
    ->group(function () {
        // Request to gateway
        Route::post('request/{cart}', [PaymentController::class, 'payRequest'])
            ->can('pay', Gateway::class.',cart')
            ->name('request');

        // Response Gateway
        Route::post('response/{payment}', [PaymentController::class, 'payResponse'])
            ->can('responsePay', Gateway::class.',payment')
            ->name('response');

        Route::get('{payment}', [PaymentController::class, 'check'])
            ->name('check');
    });
