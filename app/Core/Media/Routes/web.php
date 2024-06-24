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

use App\Core\Media\Entities\Contracts\MediaEntityContract;
use App\Core\Media\Http\Controllers\MediaController;
use Illuminate\Support\Facades\Route;

Route::prefix('core/files')
    ->name('core.files.')
    ->group(static function (): void {
        Route::get('list', [MediaController::class, 'index'])
            ->can('viewAny', MediaEntityContract::class)
            ->name('list')
        ;

        Route::get('{uuid}/edit', [MediaController::class, 'edit'])
            ->name('edit')
        ;

        Route::post('{uuid}/update', [MediaController::class, 'update'])
            ->name('update')
        ;

        Route::post('{uuid}/delete', [MediaController::class, 'delete'])
            ->name('delete');
    });
