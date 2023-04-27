<?php

use App\Modules\Marketing\PageEditor\Entities\PageMeta;
use App\Modules\Marketing\PageEditor\Http\Controllers\PageMetaController;
use Illuminate\Support\Facades\Route;

Route::prefix('marketing/page-meta')
    ->name('marketing.pageMeta.')
    ->group(function () {
        Route::post('updateForm', [PageMetaController::class, 'updateForm'])
            ->can('updateForm', PageMeta::class)
            ->name('updateForm');

        Route::post('add', [PageMetaController::class, 'createOrUpdate'])
            ->can('create', PageMeta::class)
            ->name('store');

        Route::post('{pageMeta}/edit', [PageMetaController::class, 'createOrUpdate'])
            ->can('update', 'pageMeta')
            ->name('update');
    });
