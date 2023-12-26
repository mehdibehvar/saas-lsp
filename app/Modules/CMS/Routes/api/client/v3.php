<?php

use App\Modules\CMS\Http\Controllers\API\V3\Client\PostController;
use Illuminate\Support\Facades\Route;

Route::prefix('cms')->group(function () {
    Route::prefix('post')->group(function () {
        Route::get('/', [PostController::class, 'index']);
        Route::get('/{id}', [PostController::class, 'show']);
        Route::patch('/{id}', [PostController::class, 'signal'])->middleware('auth:api');
    });
});
