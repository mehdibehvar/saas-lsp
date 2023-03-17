<?php

// Payments
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Http\Controllers\GatewayController;
use App\Modules\SalesFlow\Payment\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::prefix('app/salesflow/gateway')
    ->middleware('auth')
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

Route::prefix('app/salesflow/payment')
    ->middleware('auth')
    ->name('salesflow.payment.')
    ->group(function () {
        Route::get('list', [PaymentController::class, 'list'])
            ->can('viewAny', Payment::class)
            ->name('list');

        // Request to gateway
        Route::get('request/{cart}', [PaymentController::class, 'payRequest'])
            ->name('request');

        // Response Gateway
        Route::get('response/{payment}', [PaymentController::class, 'payResponse'])
            ->name('response');
    });
