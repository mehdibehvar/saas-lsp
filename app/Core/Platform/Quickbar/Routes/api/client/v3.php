<?php

use App\Core\Platform\Quickbar\Http\Controllers\API\V3\Client\QuickbarLinkController;
use Illuminate\Support\Facades\Route;

Route::prefix('quickbar-link')->name('quickbar-link.')->group(function () {
    Route::get('/', [QuickbarLinkController::class, 'index'])->name('index');
    Route::get('/{id}', [QuickbarLinkController::class, 'show'])->name('show');
    Route::patch('/{id}', [QuickbarLinkController::class, 'signal'])->name('signal')->middleware('auth:api');
});