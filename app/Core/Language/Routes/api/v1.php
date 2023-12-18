<?php

use Illuminate\Support\Facades\Route;
use App\Core\Language\Http\Controllers\V1\Client\LanguageApiController;

Route::prefix('v1')->group(function (): void {
    Route::prefix('client')->group(function (): void {
        Route::get('language', [LanguageApiController::class, 'index']);
        Route::get('language/images', [LanguageApiController::class, 'getMultiLangImages']);
    });
});
