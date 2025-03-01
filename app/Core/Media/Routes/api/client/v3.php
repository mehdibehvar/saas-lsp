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

use App\Core\Media\Http\Controllers\API\V3\Client\ClientMediaController;
use Illuminate\Support\Facades\Route;

Route::prefix('media')->name('media.')->group(static function (): void {
    Route::post('/store-fake', [ClientMediaController::class, 'storeFake'])
        ->middleware(['throttle:5'])
        ->name('fake_store');
    Route::post('/store/{entityType}/{entityId}', [ClientMediaController::class, 'store'])
        ->middleware(['auth:api', 'throttle:5'])
        ->name('store');
    Route::put('/update/{uuid}', [ClientMediaController::class, 'update'])
        ->name('update')
        ->middleware('auth:api');
    Route::get('/show/{uuid}', [ClientMediaController::class, 'showMedia'])->name('show');
    Route::get('/list/{entityType}/{entityId}', [ClientMediaController::class, 'list'])->name('index');
    Route::get('/allowed-configs', [ClientMediaController::class, 'allowedConfigs'])->name('allowed_configs');
    Route::delete('/delete/{uuid}', [ClientMediaController::class, 'delete'])
        ->name('delete')
        ->middleware('auth:api');
    Route::delete('/clear/{entityType}/{entityId}', [ClientMediaController::class, 'clear'])
        ->name('clear')
        ->middleware('auth:api');
});
