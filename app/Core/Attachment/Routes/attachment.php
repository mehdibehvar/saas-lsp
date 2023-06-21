<?php

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Http\Controllers\AttachmentController;
use Illuminate\Support\Facades\Route;

Route::prefix('core/file-manager')
    ->name('core.file.manager.')
    ->group(function () {
        Route::get('list', [AttachmentController::class, 'list'])
            ->can('viewAny', Attachment::class)
            ->name('list');

        Route::post('add', [AttachmentController::class, 'createOrUpdate'])
            ->can('create', Attachment::class)
            ->name('store');

        Route::get('{attachment}/edit', [AttachmentController::class, 'edit'])
            ->can('update', 'attachment')
            ->name('edit');

        Route::post('{attachment}/update', [AttachmentController::class, 'createOrUpdate'])
            ->can('update', 'attachment')
            ->name('update');

        Route::post('{attachment}/delete', [AttachmentController::class, 'delete'])
            ->can('delete', 'attachment')
            ->name('delete');

        Route::post('storeCKEditorFiles', [AttachmentController::class, 'storeCKEditorFiles'])
            ->can('create', 'attachment')
            ->name('storeCKEditorFiles');
    });
