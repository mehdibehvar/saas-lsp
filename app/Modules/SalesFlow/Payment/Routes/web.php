<?php

use App\Http\Middleware\VerifyCsrfToken;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Http\Controllers\GatewayController;
use App\Modules\SalesFlow\Payment\Http\Controllers\PaymentController;
use App\Modules\SalesFlow\Payment\Http\Controllers\QuickPayController;
use Illuminate\Support\Facades\Route;

// Gateways
Route::prefix('salesflow/gateway')
    ->name('salesflow.gateway.')
    ->group(function () {
        Route::get('list', [GatewayController::class, 'list'])
            ->can('viewAny', Gateway::class)
            ->name('list');

        Route::get('add', [GatewayController::class, 'add'])
            ->can('create', Gateway::class)
            ->name('add');

        Route::post('add', [GatewayController::class, 'createOrUpdate'])
            ->can('create', Gateway::class)
            ->name('store');

        Route::post('{gateway}/edit', [GatewayController::class, 'createOrUpdate'])
            ->can('update', 'gateway')
            ->name('update');

        Route::post('{gateway}/delete', [GatewayController::class, 'delete'])
            ->can('delete', 'gateway')
            ->name('delete');

        Route::post('{gateway}/select-default', [GatewayController::class, 'selectDefault'])
            ->can('update', 'gateway')
            ->name('selectDefault');
    });

// Payments
Route::prefix('salesflow/payment')
    ->name('salesflow.payment.')
    ->group(function () {
        Route::get('list', [PaymentController::class, 'list'])
            ->can('viewAny', Payment::class)
            ->name('list');

        Route::post('{payment}/cancel-snap-pay', [PaymentController::class, 'cancelSnapPay'])
            ->can('update', 'payment')
            ->name('cancelSnapPay');

        Route::post('{payment}/update-snap-pay', [PaymentController::class, 'updateSnapPay'])
            ->can('update', 'payment')
            ->name('updateSnapPay');
    });

// Pay routes
Route::prefix('salesflow/payment/{payment}')
    ->name('payment.')
    ->group(function () {
        Route::get('pay', [PaymentController::class, 'pay'])
            ->name('pay');

        Route::any('verify', [PaymentController::class, 'verify'])
            ->name('verify')
            ->withoutMiddleware(VerifyCsrfToken::class);
    });

// Quick pay routes
Route::prefix('salesflow/payment')
    ->name('payment.')
    ->group(function () {
        Route::get('quick/pay/{gateway}', [QuickPayController::class, 'qPay'])
            ->name('qPay');
    });
