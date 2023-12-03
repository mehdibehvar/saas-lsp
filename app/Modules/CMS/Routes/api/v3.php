<?php

use App\Modules\CMS\Http\Controllers\API\V3\PostController;
use Illuminate\Support\Facades\Route;

Route::prefix('cms')->group(function () {
    Route::get('/list',[PostController::class, 'list']);
    Route::get('/{post}', [PostController::class, 'show']);
});
