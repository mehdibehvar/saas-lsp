<?php

use App\Modules\SalesFlow\Payment\Http\Controllers\API\V3\Client\GatewayController;
use App\Modules\SalesFlow\Payment\Http\Controllers\API\V3\Client\PaymentController;
use Illuminate\Support\Facades\Route;

Route::prefix('gateway')->name('gateway.')->group(function () {
    Route::get('/', [GatewayController::class, 'index'])
        ->name('index')
        ->middleware('auth:api');
    Route::get('/{id}', [GatewayController::class, 'show'])
        ->name('show')
        ->middleware('auth:api');
    //    Route::patch('/{id}', [GatewayController::class, 'signal'])->name('signal')->middleware('auth:api');
});

Route::prefix('payment')->name('payment.')->group(function () {
    //    Route::get('/', [PaymentController::class, 'index'])->name('index');
    Route::get('/{id}', [PaymentController::class, 'show'])
        ->name('show')
        ->middleware('auth:api');
    //    Route::patch('/{id}', [PaymentController::class, 'signal'])->name('signal')->middleware('auth:api');
    Route::get('quick/pay/{gateway}', [PaymentController::class, 'qPay'])
        ->name('qPay')
        ->middleware('auth:api');
});
