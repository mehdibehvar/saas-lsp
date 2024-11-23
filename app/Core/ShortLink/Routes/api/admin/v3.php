<?php

use App\Core\ShortLink\Http\Controllers\API\V3\Admin\ShortLinkController;
use Illuminate\Support\Facades\Route;

Route::prefix('short-link')->name('short-link.')->middleware('auth:api')->group(function () {
    Route::get('/', [ShortLinkController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [ShortLinkController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [ShortLinkController::class, 'show'])->name('show');
    Route::patch('/{id}', [ShortLinkController::class, 'signal'])->name('signal');
    Route::post('/', [ShortLinkController::class, 'store'])->name('store');
    Route::put('/{id}', [ShortLinkController::class, 'update'])->name('update');
    Route::delete('/{id}', [ShortLinkController::class, 'delete'])->name('delete');
});