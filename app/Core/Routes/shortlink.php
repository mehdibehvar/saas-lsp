<?php

use Core\Shortlinks\Http\Controllers\ShortlinkController;
use Illuminate\Support\Facades\Route;

Route::prefix('app/core/link-shorter')
    ->middleware('auth')
    ->name('core.shortlinks.')
    ->group(function () {
        Route::get('list', [ShortlinkController::class, 'list'])
            ->name('list');

        Route::post('create', [ShortlinkController::class, 'createOrUpdate'])
            ->name('store');

        Route::get('edit/{id}', [ShortlinkController::class, 'edit'])
            ->name('edit');
        Route::post('update/{id}', [ShortlinkController::class, 'createOrUpdate'])
            ->name('update');

        Route::post('delete/{id}', [ShortlinkController::class, 'delete'])
            ->name('delete');
        Route::post('bulk/delete', [ShortlinkController::class, 'bulkDelete'])
            ->name('bulkDelete');
    });
