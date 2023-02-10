<?php

use App\Core\Shortlinks\Http\Controllers\ShortlinkController;
use Illuminate\Support\Facades\Route;

Route::prefix('app/core/shortlinks')
    ->middleware('auth')
    ->name('core.shortlinks.')
    ->group(function () {
        Route::get('list', [ShortlinkController::class, 'list'])
            ->name('list');

        Route::post('add', [ShortlinkController::class, 'createOrUpdate'])
            ->name('store');

        Route::get('edit/{shortlink}', [ShortlinkController::class, 'edit'])
            ->name('edit');

        Route::post('update/{shortlink}', [ShortlinkController::class, 'createOrUpdate'])
            ->name('update');

        Route::post('delete/{shortlink}', [ShortlinkController::class, 'delete'])
            ->name('delete');

        Route::post('bulk/delete', [ShortlinkController::class, 'bulkDelete'])
            ->name('bulkDelete');
    });
