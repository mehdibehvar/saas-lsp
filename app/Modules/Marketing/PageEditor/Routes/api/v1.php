<?php

use App\Modules\Marketing\PageEditor\Entities\PageMeta;
use App\Modules\Marketing\PageEditor\Http\Controllers\API\PageMetaController;
use Illuminate\Support\Facades\Route;

Route::prefix('marketing/page-meta')
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::get('getMetadata', [PageMetaController::class, 'getMetadata'])
            ->can('getMetadata', PageMeta::class);

        Route::post('updateForm', [PageMetaController::class, 'updateForm'])
            ->can('updateForm', PageMeta::class);

        Route::post('add', [PageMetaController::class, 'createOrUpdate'])
            ->can('create', PageMeta::class);

        Route::post('{pageMeta}/edit', [PageMetaController::class, 'createOrUpdate'])
            ->can('update', 'pageMeta');
    });
