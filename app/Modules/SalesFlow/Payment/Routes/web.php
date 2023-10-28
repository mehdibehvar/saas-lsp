<?php

// Payments
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Http\Controllers\GatewayController;
use App\Modules\SalesFlow\Payment\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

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

Route::prefix('salesflow/payment')
    ->name('salesflow.payment.')
    ->group(function () {
        Route::get('list', [PaymentController::class, 'list'])
            ->can('viewAny', Payment::class)
            ->name('list');

        Route::post('direct/request', [PaymentController::class, 'directRequest'])
            ->name('directRequest');

        Route::get('direct/response/{payment}', [PaymentController::class, 'directResponse'])
            ->can('responsePay', Gateway::class.',payment')
            ->name('directResponse');
    });

Route::get('payment/{payment}/redirect', [PaymentController::class, 'redirect'])->name('payment.redirect');
Route::any('payment/{payment}/callback', [PaymentController::class, 'callback'])->name('payment.callback');
