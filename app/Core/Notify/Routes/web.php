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

use App\Core\Notify\Entities\EventNotification;
use App\Core\Notify\Entities\MassNotification;
use App\Core\Notify\Entities\SmsCodeConfig;
use App\Core\Notify\Http\Controllers\EventNotificationController;
use App\Core\Notify\Http\Controllers\MassNotificationController;
use App\Core\Notify\Http\Controllers\SmsCodeController;
use Illuminate\Support\Facades\Route;

Route::prefix('core/event-notifications')
    ->name('core.eventNotification.')
    ->group(static function (): void {
        Route::get('list', [EventNotificationController::class, 'list'])
            ->can('viewAny', EventNotification::class)
            ->name('list')
        ;

        Route::get('add', [EventNotificationController::class, 'add'])
            ->can('create', EventNotification::class)
            ->name('add')
        ;

        Route::post('add', [EventNotificationController::class, 'createOrUpdate'])
            ->can('create', EventNotification::class)
            ->name('store')
        ;

        Route::post('update-form', [EventNotificationController::class, 'updateForm'])
            ->can('create', EventNotification::class)
            ->name('updateForm')
        ;

        Route::get('{eventNotification}/edit', [EventNotificationController::class, 'edit'])
            ->can('update', 'eventNotification')
            ->name('edit')
        ;

        Route::post('{eventNotification}/edit', [EventNotificationController::class, 'createOrUpdate'])
            ->can('update', 'eventNotification')
            ->name('update')
        ;

        Route::post('{eventNotification}/delete', [EventNotificationController::class, 'delete'])
            ->can('delete', 'eventNotification')
            ->name('delete')
        ;
        Route::post('update', [EventNotificationController::class, 'handleNotificationProcessing'])
            ->name('processNotifications')
        ;
    })
;

Route::prefix('core/mass-notifications')
    ->name('core.mass-notifications.')
    ->group(static function (): void {
        Route::get('add', [MassNotificationController::class, 'add'])
            ->can('create', MassNotification::class)
            ->name('add')
        ;

        Route::post('add', [MassNotificationController::class, 'createOrUpdate'])
            ->can('create', MassNotification::class)
            ->name('store')
        ;

        Route::get('{massNotification}/edit', [MassNotificationController::class, 'editForm'])
            ->can('update', 'massNotification')
            ->name('edit')
        ;

        Route::post('{massNotification}/edit', [MassNotificationController::class, 'createOrUpdate'])
            ->can('update', 'massNotification')
            ->name('update')
        ;

        Route::post('test/send', [MassNotificationController::class, 'testSend'])
            ->name('testSend')
        ;

        Route::get('get-for-select/entities', [MassNotificationController::class, 'getForSelect'])
            ->name('getForSelect')
        ;
    })
;

Route::get('core/marketing/sms-codes', [SmsCodeController::class, 'screen'])
    ->can('screen', SmsCodeConfig::class)
    ->name('core.notify.sms-code-config');
