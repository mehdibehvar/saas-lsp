<?php

use App\Modules\CMS\Http\Controllers\API\V3\PostController;
use Illuminate\Support\Facades\Route;

Route::prefix('cms')->group(function () {
    Route::get('/',[PostController::class, 'index']);
    Route::get('/{id}', [PostController::class, 'show']);
});
