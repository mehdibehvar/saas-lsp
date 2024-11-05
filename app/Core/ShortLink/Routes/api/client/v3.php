<?php

use App\Core\ShortLink\Http\Controllers\API\V3\Client\ShortLinkController;
use Illuminate\Support\Facades\Route;

Route::prefix('short-link')->name('short-link.')->group(function () {
    Route::get('/', [ShortLinkController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [ShortLinkController::class, 'show'])->name('show');
    Route::patch('/{id}', [ShortLinkController::class, 'signal'])->name('signal')->middleware('auth:api');
});