<?php

use Illuminate\Support\Facades\Route;
use App\Modules\CMS\Http\Controllers\API\PostController;

Route::prefix('cms')->group(function () {
    Route::get('', [PostController::class, 'list']);
    Route::get('{id}', [PostController::class, 'find']);
    Route::get('param', [PostController::class, 'param']);
    Route::put('{post:id}/signal', [PostController::class, 'signal']);
});
