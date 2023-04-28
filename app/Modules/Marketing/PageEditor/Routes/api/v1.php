<?php

use App\Modules\Marketing\PageEditor\Http\Controllers\API\PageMetaController;
use Illuminate\Support\Facades\Route;

Route::prefix('marketing/page-meta')
    ->group(function () {
        Route::get('getMetadata', [PageMetaController::class, 'getMetadata']);
        Route::post('updateForm', [PageMetaController::class, 'updateForm']);
        Route::post('add', [PageMetaController::class, 'createOrUpdate']);
        Route::post('{pageMeta}/edit', [PageMetaController::class, 'createOrUpdate']);
    });
