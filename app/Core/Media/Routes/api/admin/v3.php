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

use App\Core\Media\Http\Controllers\API\V3\Admin\AdminMediaController;
use Illuminate\Support\Facades\Route;

Route::prefix('media')->name('media.')->middleware('auth:api')->group(static function (): void {
    Route::post('/store-fake', [AdminMediaController::class, 'storeFake'])->name('fake_store');
    Route::post('/store/{entityType}/{entityId}', [AdminMediaController::class, 'store'])->name('store');
    Route::put('/update/{uuid}', [AdminMediaController::class, 'update'])->name('update');
    Route::get('/show/{uuid}', [AdminMediaController::class, 'showMedia'])->name('show');
    Route::get('/list/{entityType}/{entityId}', [AdminMediaController::class, 'list'])->name('index');
    Route::get('/allowed-configs', [AdminMediaController::class, 'allowedConfigs'])->withoutMiddleware('auth:api')->name('allowed_configs');
    Route::delete('/delete/{uuid}', [AdminMediaController::class, 'delete'])->name('delete');
    Route::delete('/clear/{entityType}/{entityId}', [AdminMediaController::class, 'clear'])->name('clear');
});
