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

use App\Core\Comment\Http\Controllers\API\CommentController;
use Illuminate\Support\Facades\Route;

Route::prefix('comment')
    ->name('api.comment')
    ->group(static function (): void {
        Route::get('', [CommentController::class, 'list']);
        Route::get('{id}', [CommentController::class, 'find']);
        Route::post('', [CommentController::class, 'create'])
            ->name('store')
        ;
    });
