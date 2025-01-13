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

use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Notify\Entities\MassNotification;
use App\Core\Notify\Entities\SmsCodeConfig;
use App\Core\Notify\Http\Controllers\EventNotifyConfigController;
use App\Core\Notify\Http\Controllers\MassNotificationController;
use App\Core\Notify\Http\Controllers\SmsCodeController;
use Illuminate\Support\Facades\Route;

Route::prefix('core/event-notify-config')
    ->name('core.eventNotifyConfig.')
    ->group(static function (): void {
        Route::get('list', [EventNotifyConfigController::class, 'list'])
            ->can('viewAny', EventNotifyConfig::class)
            ->name('list')
        ;

        Route::post('update-form', [EventNotifyConfigController::class, 'updateForm'])
            ->can('create', EventNotifyConfig::class)
            ->name('updateForm')
        ;

        Route::get('add', [EventNotifyConfigController::class, 'add'])
            ->can('create', EventNotifyConfig::class)
            ->name('add')
        ;

        Route::post('add', [EventNotifyConfigController::class, 'create'])
            ->can('create', EventNotifyConfig::class)
            ->name('store')
        ;

        Route::get('{eventNotifyConfig}/edit', [EventNotifyConfigController::class, 'edit'])
            ->can('update', 'eventNotifyConfig')
            ->name('edit')
        ;

        Route::post('{eventNotifyConfig}/edit', [EventNotifyConfigController::class, 'update'])
            ->can('update', 'eventNotifyConfig')
            ->name('update')
        ;

        Route::post('{eventNotifyConfig}/delete', [EventNotifyConfigController::class, 'delete'])
            ->can('delete', 'eventNotifyConfig')
            ->name('delete')
        ;

        Route::post('bulk-store', [EventNotifyConfigController::class, 'bulkStore'])
            ->name('bulkStore')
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
