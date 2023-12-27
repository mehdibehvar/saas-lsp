<?php

use App\Modules\CMS\Http\Controllers\API\V3\Client\PostController;
use App\Modules\CMS\Http\Controllers\API\V3\Client\HookController;
use Illuminate\Support\Facades\Route;

Route::prefix('post')->name('post.')->group(function () {
    Route::get('/', [PostController::class, 'index'])->name('index');
    Route::get('/{id}', [PostController::class, 'show'])->name('show');
    Route::patch('/{id}', [PostController::class, 'signal'])->name('signal')->middleware('auth:api');
});

Route::prefix('hook')->name('hook.')->group(function () {
    Route::get('/', [HookController::class, 'index'])->name('index');
    Route::get('/{id}', [HookController::class, 'show'])->name('show');
    Route::patch('/{id}', [HookController::class, 'signal'])->name('signal')->middleware('auth:api');
});