<?php

use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Http\Controllers\API\V1\PaymentController;
use Illuminate\Support\Facades\Route;

Route::prefix('payment')
    ->middleware('auth:sanctum')
    ->name('salesflow.payment.')
    ->group(function () {
        Route::post('request-link/{cart}/{gateway}', [PaymentController::class, 'requestLink'])
            ->can('pay', Gateway::class.',cart,gateway')
            ->name('requestLink');

        Route::get('{payment}', [PaymentController::class, 'check'])
            ->name('check');
    });
