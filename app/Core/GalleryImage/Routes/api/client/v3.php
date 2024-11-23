<?php

use App\Core\GalleryImage\Http\Controllers\API\V3\Client\GalleryImageController;
use Illuminate\Support\Facades\Route;

Route::prefix('gallery-image')->name('gallery-image.')->group(function () {
    Route::get('/', [GalleryImageController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [GalleryImageController::class, 'show'])->name('show');
    Route::patch('/{id}', [GalleryImageController::class, 'signal'])->name('signal')->middleware('auth:api');
});