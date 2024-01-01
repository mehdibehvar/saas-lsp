<?php

use Illuminate\Support\Facades\Route;
use App\Modules\CMS\Http\Controllers\API\PostController;

Route::prefix('cms')->group(function () {
    Route::get('rich', [PostController::class, 'rich']);
    Route::get('param', [PostController::class, 'param']);
    Route::get('/', [PostController::class, 'list']);
    Route::get('{id}', [PostController::class, 'find']);
    Route::put('{post:id}/signal', [PostController::class, 'signal'])->name('api.cms.signal');
});
