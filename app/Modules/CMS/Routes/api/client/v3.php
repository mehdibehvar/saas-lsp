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

use App\Modules\CMS\Http\Controllers\API\V3\Client\HookController;
use App\Modules\CMS\Http\Controllers\API\V3\Client\HookDownloadController;
use App\Modules\CMS\Http\Controllers\API\V3\Client\PostController;
use App\Modules\CMS\Http\Controllers\API\V3\Client\PostsSeriesController;
use App\Modules\CMS\Http\Controllers\API\V3\Client\SeriesController;
use Illuminate\Support\Facades\Route;

Route::prefix('post')->name('post.')->group(static function (): void {
    Route::get('/', [PostController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [PostController::class, 'show'])->name('show');
    Route::patch('/{id}', [PostController::class, 'signal'])->name('signal')->middleware('auth:api');
});

Route::prefix('hook')->name('hook.')->group(static function (): void {
    Route::get('/', [HookController::class, 'index'])->name('index');
    Route::get('/{slug}/{field?}', [HookController::class, 'show'])->name('show');
    Route::patch('/{id}', [HookController::class, 'customSignal'])->name('signal');
});

Route::prefix('hook-download')->name('hook-download.')->group(static function (): void {
    Route::post('/{id}', [HookDownloadController::class, 'store'])->name('store');
});

Route::prefix('terminology')->name('terminology.')->group(static function (): void {
    Route::get('/', [PostController::class, 'terminologyIndex'])->name('index');
    Route::get('/count', [PostController::class, 'terminologyPostsCount'])->name('count');
});

Route::prefix('series')->name('series.')->group(static function (): void {
    Route::get('/', [SeriesController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [SeriesController::class, 'show'])->name('show');
    Route::patch('/{id}', [SeriesController::class, 'signal'])->name('signal')->middleware('auth:api');
});

Route::prefix('posts-series')->name('posts-series.')->group(static function (): void {
    Route::get('/', [PostsSeriesController::class, 'index'])->name('index');
    Route::get('/simple', [PostsSeriesController::class, 'simpleIndex'])->name('simpleIndex');
    Route::get('/{id}/{field?}', [PostsSeriesController::class, 'show'])->name('show');
    Route::patch('/{id}', [PostsSeriesController::class, 'signal'])->name('signal')->middleware('auth:api');
});
