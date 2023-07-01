<?php

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Http\Controllers\API\AttachmentController;
use Illuminate\Support\Facades\Route;

Route::post('core/file-manager/storeCKEditorFiles', [AttachmentController::class, 'storeCKEditorFiles'])
    ->middleware('auth:sanctum')
    ->can('create', Attachment::class)
    ->name('api.storeCKEditorFiles');
