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

use App\Core\Notify\Entities\MassNotification;
use App\Core\Notify\Entities\NotificationMessage;
use App\Core\Notify\Http\Controllers\MassNotificationController;
use App\Core\Notify\Http\Controllers\NotificationMessageController;
use Illuminate\Support\Facades\Route;

Route::prefix('core/notifications')
    ->name('core.notificationMessage.')
    ->group(static function (): void {
        Route::get('list', [NotificationMessageController::class, 'list'])
            ->can('viewAny', NotificationMessage::class)
            ->name('list')
        ;

        Route::get('add', [NotificationMessageController::class, 'add'])
            ->can('create', NotificationMessage::class)
            ->name('add')
        ;

        Route::post('add', [NotificationMessageController::class, 'createOrUpdate'])
            ->can('create', NotificationMessage::class)
            ->name('store')
        ;

        Route::post('update-form', [NotificationMessageController::class, 'updateForm'])
            ->can('create', NotificationMessage::class)
            ->name('updateForm')
        ;

        Route::get('{notificationMessage}/edit', [NotificationMessageController::class, 'edit'])
            ->can('update', 'notificationMessage')
            ->name('edit')
        ;

        Route::post('{notificationMessage}/edit', [NotificationMessageController::class, 'createOrUpdate'])
            ->can('update', 'notificationMessage')
            ->name('update')
        ;

        Route::post('{notificationMessage}/delete', [NotificationMessageController::class, 'delete'])
            ->can('delete', 'notificationMessage')
            ->name('delete')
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
    });
