<?php

use Core\Attachment\Http\Controllers\AttachmentController;
use Illuminate\Support\Facades\Route;

Route::prefix('app/core/file-manager')
    ->name('core.file.manager.')
    ->group(function () {
        Route::get('list', [AttachmentController::class, 'list'])
            ->name('list');

        Route::post('add', [AttachmentController::class, 'createOrUpdate'])
            ->name('store');

        Route::get('{attachment}/edit', [AttachmentController::class, 'edit'])
            ->name('edit');
        Route::post('{attachment}/update', [AttachmentController::class, 'createOrUpdate'])
            ->name('update');

        Route::post('{attachment}/delete', [AttachmentController::class, 'delete'])
            ->name('delete');
    });
