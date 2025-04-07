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

use App\Core\Platform\Http\Controllers\API\V3\Client\ClientSettingController;
use App\Core\Platform\Http\Controllers\API\V3\Client\SettingController;
use App\Core\Platform\Http\Controllers\API\V3\Client\ThemeController;
use Illuminate\Support\Facades\Route;

Route::prefix('setting')->name('setting.')->group(static function (): void {
    Route::get('/', [SettingController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [SettingController::class, 'show'])->name('show');
    // Route::patch('/{id}', [SettingController::class, 'signal'])->name('signal')->middleware('auth:api');
});

Route::prefix('theme')->name('theme.')->group(static function (): void {
    Route::get('/', [ThemeController::class, 'index'])
        ->name('index')
        ->middleware('response.cache:60')
    ;
    Route::get('/active/current', [ThemeController::class, 'current'])->name('current');

    Route::get('/{id}/{field?}', [ThemeController::class, 'show'])
        ->name('show')
        ->middleware('response.cache:60')
    ;
    // Route::patch('/{id}', [ThemeController::class, 'signal'])->name('signal')->middleware('auth:api');
});
// Route::prefix('platform')->name('platform.')->group(function () {
//     Route::get('/', [PlatformController::class, 'index'])->name('index');
//     Route::get('/{id}', [PlatformController::class, 'show'])->name('show');
//     Route::patch('/{id}', [PlatformController::class, 'signal'])->name('signal')->middleware('auth:api');
// });
Route::prefix('client-setting')->name('client-setting.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [ClientSettingController::class, 'index'])->name('index');
    Route::get('/{identifier}/{field?}', [ClientSettingController::class, 'show'])->name('show');
    Route::post('/', [ClientSettingController::class, 'store'])->name('store');
    Route::put('/{identifier}', [ClientSettingController::class, 'update'])->name('update');
    Route::delete('/{identifier}', [ClientSettingController::class, 'delete'])->name('delete');
});
