<?php

use Core\Attachment\Http\Controllers\AttachmentController;
use Illuminate\Support\Facades\Route;

Route::prefix('app/core/file-manager')
    ->name('core.file.manager.')
    ->group(function () {
        Route::get('list', [AttachmentController::class, 'list'])
            ->name('list');

        Route::post('add', [AttachmentController::class, 'createOrUpdate'])
            ->name('add');
    });
