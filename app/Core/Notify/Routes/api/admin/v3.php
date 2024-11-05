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

use App\Core\Notify\Http\Controllers\API\V3\Admin\EventNotificationController;
use App\Core\Notify\Http\Controllers\API\V3\Admin\NotificationController;
use App\Core\Notify\Http\Controllers\API\V3\Admin\NotificationTemplateController;
use App\Core\Notify\Http\Controllers\API\V3\Admin\NotificationUserController;
use App\Core\Notify\Http\Controllers\API\V3\Admin\SmsCodeConfigController;
use App\Core\Notify\Http\Controllers\API\V3\Admin\UserTelegramController;
use Illuminate\Support\Facades\Route;

Route::prefix('notification-user')
    ->name('notification-user.')
    ->middleware('auth:api')
    ->group(static function (): void {
        Route::get('/', [NotificationUserController::class, 'index'])->name('index');
        Route::get('/{id}/{field?}', [NotificationUserController::class, 'show'])->name('show');
        Route::get('/key-val-list/{field}', [NotificationUserController::class, 'keyValList'])
            ->name('keyValList')
        ;
        Route::patch('/{id}', [NotificationUserController::class, 'signal'])->name('signal');
        Route::post('/', [NotificationUserController::class, 'store'])->name('store');
        Route::put('/{id}', [NotificationUserController::class, 'update'])->name('update');
        Route::delete('/{id}', [NotificationUserController::class, 'delete'])->name('delete');
    })
;

Route::prefix('user-telegram')
    ->name('user-telegram.')
    ->middleware('auth:api')
    ->group(static function (): void {
        Route::get('/', [UserTelegramController::class, 'index'])->name('index');
        Route::get('/{id}/{field?}', [UserTelegramController::class, 'show'])->name('show');
        Route::get('/key-val-list/{field}', [UserTelegramController::class, 'keyValList'])
            ->name('keyValList')
        ;
        Route::patch('/{id}', [UserTelegramController::class, 'signal'])->name('signal');
        Route::post('/', [UserTelegramController::class, 'store'])->name('store');
        Route::put('/{id}', [UserTelegramController::class, 'update'])->name('update');
        Route::delete('/{id}', [UserTelegramController::class, 'delete'])->name('delete');
    })
;

Route::prefix('notification')
    ->name('notification.')
    ->middleware('auth:api')
    ->group(static function (): void {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::get('/{id}/{field?}', [NotificationController::class, 'show'])->name('show');
        Route::get('/key-val-list/{field}', [NotificationController::class, 'keyValList'])
            ->name('keyValList')
        ;
        Route::patch('/{id}', [NotificationController::class, 'signal'])->name('signal');
        Route::post('/', [NotificationController::class, 'store'])->name('store');
        Route::put('/{id}', [NotificationController::class, 'update'])->name('update');
        Route::delete('/{id}', [NotificationController::class, 'delete'])->name('delete');
    })
;

Route::prefix('sms-code')
    ->name('sms-code.')
    ->middleware('auth:api')
    ->group(static function (): void {
        Route::get('/', [SmsCodeConfigController::class, 'index'])->name('index');
        Route::get('/{id}/{field?}', [SmsCodeConfigController::class, 'show'])->name('show');
        Route::get('/key-val-list/{field}', [SmsCodeConfigController::class, 'keyValList'])
            ->name('keyValList')
        ;
        Route::patch('/{id}', [SmsCodeConfigController::class, 'signal'])->name('signal');
        Route::post('/', [SmsCodeConfigController::class, 'store'])->name('store');
        Route::put('/{id}', [SmsCodeConfigController::class, 'update'])->name('update');
        Route::delete('/{id}', [SmsCodeConfigController::class, 'delete'])->name('delete');
    })
;

Route::prefix('notification-template')
    ->name('notification-template.')
    ->middleware('auth:api')
    ->group(static function (): void {
        Route::get('/', [NotificationTemplateController::class, 'index'])->name('index');
        Route::get('/{id}/{field?}', [NotificationTemplateController::class, 'show'])->name('show');
        Route::get('/key-val-list/{field}', [NotificationTemplateController::class, 'keyValList'])
            ->name('keyValList')
        ;
        Route::patch('/{id}', [NotificationTemplateController::class, 'signal'])->name('signal');
        Route::post('/', [NotificationTemplateController::class, 'store'])->name('store');
        Route::put('/{id}', [NotificationTemplateController::class, 'update'])->name('update');
        Route::delete('/{id}', [NotificationTemplateController::class, 'delete'])->name('delete');
    })
;

Route::prefix('notification-message')
    ->name('notification-message.')
    ->middleware('auth:api')
    ->group(static function (): void {
        Route::get('/', [EventNotificationController::class, 'index'])->name('index');
        Route::get('/{id}/{field?}', [EventNotificationController::class, 'show'])->name('show');
        Route::get('/key-val-list/{field}', [EventNotificationController::class, 'keyValList'])
            ->name('keyValList')
        ;
        Route::patch('/{id}', [EventNotificationController::class, 'signal'])->name('signal');
        Route::post('/', [EventNotificationController::class, 'store'])->name('store');
        Route::put('/{id}', [EventNotificationController::class, 'update'])->name('update');
        Route::delete('/{id}', [EventNotificationController::class, 'delete'])->name('delete');
    });
