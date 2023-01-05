<?php

use Core\Shortlinks\Http\Controllers\ShortlinkController;
use Illuminate\Support\Facades\Route;

Route::prefix('app/shortlinks')
    ->middleware('auth')
    ->group(function () {
        Route::get('', [ShortlinkController::class, 'list'])
            ->name('shortlinks');

        Route::post('create', [ShortlinkController::class, 'createOrUpdate'])
            ->name('shortlinks.store');

        Route::get('edit/{id}', [ShortlinkController::class, 'editForm'])
            ->name('shortlinks.edit');
        Route::post('update/{id}', [ShortlinkController::class, 'createOrUpdate'])
            ->name('shortlinks.update');

        Route::post('delete/{id}', [ShortlinkController::class, 'delete'])
            ->name('shortlinks.delete');
        Route::post('bulk/delete', [ShortlinkController::class, 'bulkDelete'])
            ->name('shortlinks.bulkDelete');
    });
