<?php

use App\Modules\CMS\Http\Controllers\API\V3\Admin\PostController;
use App\Modules\CMS\Http\Controllers\API\V3\Admin\HookController;
use Illuminate\Support\Facades\Route;

Route::prefix('post')->name('post.')->middleware('auth:api')->group(function () {
    Route::get('/', [PostController::class, 'index'])->name('index');
    Route::get('/{id}', [PostController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [PostController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [PostController::class, 'signal'])->name('signal');
    Route::post('/', [PostController::class, 'store'])->name('store');
    Route::put('/{id}', [PostController::class, 'update'])->name('update');
    Route::delete('/{id}', [PostController::class, 'delete'])->name('delete');
});

Route::prefix('hook')->name('hook.')->middleware('auth:api')->group(function () {
    Route::get('/', [HookController::class, 'index'])->name('index');
    Route::get('/{id}', [HookController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [HookController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [HookController::class, 'signal'])->name('signal');
    Route::post('/', [HookController::class, 'store'])->name('store');
    Route::put('/{id}', [HookController::class, 'update'])->name('update');
    Route::delete('/{id}', [HookController::class, 'delete'])->name('delete');
});