<?php

use App\Modules\SalesFlow\Payment\Http\Controllers\API\V3\Client\GatewayController;
use App\Modules\SalesFlow\Payment\Http\Controllers\API\V3\Client\PaymentController;
use Illuminate\Support\Facades\Route;

Route::prefix('gateway')->name('gateway.')->group(function () {
    Route::get('/', [GatewayController::class, 'index'])
        ->name('index');

    Route::get('/snap-pay-eligible', [GatewayController::class, 'snapPayEligible'])
        ->name('snapPayEligible');
});

Route::prefix('payment')->name('payment.')->group(function () {
    Route::get('/{id}/{field?}', [PaymentController::class, 'show'])
        ->name('show')
        ->middleware('auth:api');
    Route::get('quick/pay/{gateway}', [PaymentController::class, 'qPay'])
        ->name('qPay')
        ->middleware('auth:api');
});
