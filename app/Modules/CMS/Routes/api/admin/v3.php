<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

use App\Modules\CMS\Http\Controllers\API\V3\Admin\HookController;
use App\Modules\CMS\Http\Controllers\API\V3\Admin\HookDownloadController;
use App\Modules\CMS\Http\Controllers\API\V3\Admin\PostController;
use App\Modules\CMS\Http\Controllers\API\V3\Admin\PostsSeriesController;
use App\Modules\CMS\Http\Controllers\API\V3\Admin\SeriesController;
use Illuminate\Support\Facades\Route;

Route::prefix('post')->name('post.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [PostController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [PostController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [PostController::class, 'show'])->name('show');
    Route::patch('/{id}', [PostController::class, 'signal'])->name('signal');
    Route::post('/', [PostController::class, 'store'])->name('store');
    Route::put('/{id}', [PostController::class, 'update'])->name('update');
    Route::delete('/{id}', [PostController::class, 'delete'])->name('delete');
});

Route::prefix('hook')->name('hook.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [HookController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [HookController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [HookController::class, 'show'])->name('show');
    Route::patch('/{id}', [HookController::class, 'signal'])->name('signal');
    Route::post('/', [HookController::class, 'store'])->name('store');
    Route::put('/{id}', [HookController::class, 'update'])->name('update');
    Route::delete('/{id}', [HookController::class, 'delete'])->name('delete');
});

Route::prefix('hook-download')->name('hook-download.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [HookDownloadController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [HookDownloadController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [HookDownloadController::class, 'show'])->name('show');
    Route::patch('/{id}', [HookDownloadController::class, 'signal'])->name('signal');
    Route::post('/', [HookDownloadController::class, 'store'])->name('store');
    Route::put('/{id}', [HookDownloadController::class, 'update'])->name('update');
    Route::delete('/{id}', [HookDownloadController::class, 'delete'])->name('delete');
});

Route::prefix('series')->name('series.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [SeriesController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [SeriesController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [SeriesController::class, 'show'])->name('show');
    Route::patch('/{id}', [SeriesController::class, 'signal'])->name('signal');
    Route::post('/', [SeriesController::class, 'store'])->name('store');
    Route::put('/{id}', [SeriesController::class, 'update'])->name('update');
    Route::delete('/{id}', [SeriesController::class, 'delete'])->name('delete');
});

Route::prefix('posts-series')->name('posts-series.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [PostsSeriesController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [PostsSeriesController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [PostsSeriesController::class, 'show'])->name('show');
    Route::patch('/{id}', [PostsSeriesController::class, 'signal'])->name('signal');
    Route::post('/', [PostsSeriesController::class, 'store'])->name('store');
    Route::post('/{id}', [PostsSeriesController::class, 'update'])->name('update');
    Route::delete('/{id}', [PostsSeriesController::class, 'delete'])->name('delete');
});
