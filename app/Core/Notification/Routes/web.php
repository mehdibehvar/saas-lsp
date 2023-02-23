<?php

use App\Core\Notification\Entities\NotificationTemplate;
use App\Core\Notification\Http\Controllers\NotificationTemplateController;
use Illuminate\Support\Facades\Route;

Route::prefix('app/core/notification-templates')
    ->middleware('auth')
    ->name('core.notificationTemplate.')
    ->group(function () {
        Route::get('list', [NotificationTemplateController::class, 'list'])
            ->can('viewAny', NotificationTemplate::class)
            ->name('list');

        Route::get('add', [NotificationTemplateController::class, 'add'])
            ->can('create', NotificationTemplate::class)
            ->name('add');

        Route::post('add', [NotificationTemplateController::class, 'createOrUpdate'])
            ->can('create', NotificationTemplate::class)
            ->name('store');

        Route::post('update-form', [NotificationTemplateController::class, 'updateForm'])
            ->can('create', NotificationTemplate::class)
            ->name('updateForm');

        Route::get('{notificationTemplate}/edit', [NotificationTemplateController::class, 'edit'])
            ->can('update', 'notificationTemplate')
            ->name('edit');

        Route::post('{notificationTemplate}/edit', [NotificationTemplateController::class, 'createOrUpdate'])
            ->can('update', 'notificationTemplate')
            ->name('update');

        Route::post('{notificationTemplate}/delete', [NotificationTemplateController::class, 'delete'])
            ->can('delete', 'notificationTemplate')
            ->name('delete');
    });

