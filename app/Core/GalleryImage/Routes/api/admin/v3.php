<?php

use App\Core\GalleryImage\Http\Controllers\API\V3\Admin\GalleryImageController;
use Illuminate\Support\Facades\Route;

Route::prefix('gallery-image')->name('gallery-image.')->middleware('auth:api')->group(function () {
    Route::get('/', [GalleryImageController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [GalleryImageController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [GalleryImageController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [GalleryImageController::class, 'signal'])->name('signal');
    Route::post('/', [GalleryImageController::class, 'store'])->name('store');
    Route::put('/{id}', [GalleryImageController::class, 'update'])->name('update');
    Route::delete('/{id}', [GalleryImageController::class, 'delete'])->name('delete');
});