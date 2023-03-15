<?php

// Payments
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Http\Controllers\GatewayController;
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
    });
