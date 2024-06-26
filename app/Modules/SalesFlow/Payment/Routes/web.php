<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

use App\Http\Middleware\VerifyCsrfToken;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Http\Controllers\GatewayController;
use App\Modules\SalesFlow\Payment\Http\Controllers\PaymentController;
use App\Modules\SalesFlow\Payment\Http\Controllers\QuickPayController;
use App\Modules\SalesFlow\Payment\Http\Controllers\SnapPayController;
use Illuminate\Support\Facades\Route;

// Gateways
Route::prefix('salesflow/gateway')
    ->name('salesflow.gateway.')
    ->group(static function (): void {
        Route::get('list', [GatewayController::class, 'list'])
            ->can('viewAny', Gateway::class)
            ->name('list')
        ;

        Route::get('add', [GatewayController::class, 'add'])
            ->can('create', Gateway::class)
            ->name('add')
        ;

        Route::post('add', [GatewayController::class, 'createOrUpdate'])
            ->can('create', Gateway::class)
            ->name('store')
        ;

        Route::post('{gateway}/edit', [GatewayController::class, 'createOrUpdate'])
            ->can('update', 'gateway')
            ->name('update')
        ;

        Route::post('{gateway}/delete', [GatewayController::class, 'delete'])
            ->can('delete', 'gateway')
            ->name('delete')
        ;

        Route::post('{gateway}/set-default', [GatewayController::class, 'setDefault'])
            ->can('update', 'gateway')
            ->name('setDefault')
        ;
    })
;

// Payments
Route::prefix('salesflow/payment')
    ->name('salesflow.payment.')
    ->group(static function (): void {
        Route::get('list', [PaymentController::class, 'list'])
            ->can('viewAny', Payment::class)
            ->name('list')
        ;

        Route::post('{payment}/cancel-snap-pay', [SnapPayController::class, 'cancelSnapPay'])
            ->can('cancelSnapPay', 'payment')
            ->name('cancelSnapPay')
        ;

        Route::post('{payment}/{cart_item}/cancel-item-snap-pay', [SnapPayController::class, 'cancelItemSnapPay'])
            ->can('cancelItemSnapPay', Payment::class . ',payment,cart_item')
            ->name('updateSnapPay')
        ;
    })
;

// Pay routes
Route::prefix('salesflow/payment/{payment}')
    ->name('payment.')
    ->group(static function (): void {
        Route::get('pay', [PaymentController::class, 'pay'])
            ->name('pay')
        ;

        Route::any('verify', [PaymentController::class, 'verify'])
            ->withoutMiddleware(VerifyCsrfToken::class)
            ->name('verify')
        ;
    })
;

// Quick pay routes
Route::prefix('salesflow/payment')
    ->name('payment.')
    ->group(static function (): void {
        Route::get('quick/pay/{gateway}', [QuickPayController::class, 'qPay'])
            ->name('qPay');
    });
