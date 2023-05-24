<?php

use App\Core\Attachment\Http\Controllers\API\AttachmentController;
use Illuminate\Support\Facades\Route;

Route::post('core/file-manager/storeCKEditorFiles', [AttachmentController::class, 'storeCKEditorFiles'])
     ->middleware('auth:sanctum')
    // TODO: ->can('create', 'attachment')
    ->name('api.storeCKEditorFiles');
