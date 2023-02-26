<?php

use App\Core\Notification\Entities\NotificationMessage;
use App\Core\Notification\Http\Controllers\NotificationMessageController;
use Illuminate\Support\Facades\Route;

Route::prefix('app/core/notification-templates')
    ->middleware('auth')
    ->name('core.notificationMessage.')
    ->group(function () {
        Route::get('list', [NotificationMessageController::class, 'list'])
            ->can('viewAny', NotificationMessage::class)
            ->name('list');

        Route::get('add', [NotificationMessageController::class, 'add'])
            ->can('create', NotificationMessage::class)
            ->name('add');

        Route::post('add', [NotificationMessageController::class, 'createOrUpdate'])
            ->can('create', NotificationMessage::class)
            ->name('store');

        Route::post('update-form', [NotificationMessageController::class, 'updateForm'])
            ->can('create', NotificationMessage::class)
            ->name('updateForm');

        Route::get('{notificationMessage}/edit', [NotificationMessageController::class, 'edit'])
            ->can('update', 'notificationMessage')
            ->name('edit');

        Route::post('{notificationMessage}/edit', [NotificationMessageController::class, 'createOrUpdate'])
            ->can('update', 'notificationMessage')
            ->name('update');

        Route::post('{notificationMessage}/delete', [NotificationMessageController::class, 'delete'])
            ->can('delete', 'notificationMessage')
            ->name('delete');
    });

