<?php

use App\Modules\Marketing\PageEditor\Http\Controllers\PageMetaController;
use Illuminate\Support\Facades\Route;

Route::prefix('marketing/page-meta')
    ->name('marketing.pageMeta.')
    ->group(function () {
        Route::post('updateForm', [PageMetaController::class, 'updateForm'])
            ->name('updateForm');

        Route::post('add', [PageMetaController::class, 'createOrUpdate'])
            ->name('store');

        Route::post('{pageMeta}/edit', [PageMetaController::class, 'createOrUpdate'])
            ->name('update');
    });
