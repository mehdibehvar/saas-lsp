<?php

use App\Core\Language\Http\Controllers\API\V3\Client\LanguageController;
use Illuminate\Support\Facades\Route;

Route::prefix('language')->name('language.')->group(function () {
    Route::get('/', [LanguageController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [LanguageController::class, 'show'])->name('show');
    Route::patch('/{id}', [LanguageController::class, 'signal'])->name('signal')->middleware('auth:api');
});