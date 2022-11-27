<?php

use Core\Shortlinks\Http\Controllers\CreateShortlinkController;
use Core\Shortlinks\Http\Controllers\DeleteShortlinksController;
use Core\Shortlinks\Http\Controllers\EditShortlinksController;
use Core\Shortlinks\Http\Controllers\ShortlinksController;
use Illuminate\Support\Facades\Route;

Route::prefix('app/shortlinks')->group(function () {

    Route::get('', [ShortlinksController::class, 'list'])
        ->name('shortlinks');

    Route::post('create', [CreateShortlinkController::class, 'store'])
        ->name('shortlinks.store');

    Route::get('edit/{id}', [ShortlinksController::class, 'editForm'])
        ->name('shortlinks.edit');
    Route::post('update/{id}', [EditShortlinksController::class, 'update'])
        ->name('shortlinks.update');

    Route::post('delete/{id}', [DeleteShortlinksController::class, 'delete'])
        ->name('shortlinks.delete');
    Route::post('bulk/delete', [DeleteShortlinksController::class, 'bulkDelete'])
        ->name('shortlinks.bulkDelete');
});
