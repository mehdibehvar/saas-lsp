<?php

use App\Core\Announcement\Entities\Announcement;
use App\Core\Announcement\Http\Controllers\AnnouncementController;
use Illuminate\Support\Facades\Route;

Route::prefix('core/announcement')
    ->name('core.announcement.')
    ->group(function () {
        Route::get('list', [AnnouncementController::class, 'list'])
            ->can('viewAny', Announcement::class)
            ->name('list');

        Route::get('add', [AnnouncementController::class, 'add'])
            ->can('create', Announcement::class)
            ->name('add');

        Route::post('add', [AnnouncementController::class, 'createOrUpdate'])
            ->can('create', Announcement::class)
            ->name('store');

        Route::get('{announcement}/edit', [AnnouncementController::class, 'edit'])
            ->can('update', 'announcement')
            ->name('edit');

        Route::post('{announcement}/edit', [AnnouncementController::class, 'createOrUpdate'])
            ->can('update', 'announcement')
            ->name('update');

        Route::post('{announcement}/delete', [AnnouncementController::class, 'delete'])
            ->can('delete', 'announcement')
            ->name('delete');
    });

