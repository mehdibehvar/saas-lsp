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

use App\Modules\CMS\Http\Controllers\API\PostController;
use Illuminate\Support\Facades\Route;

Route::prefix('cms')->group(static function (): void {
    Route::get('rich', [PostController::class, 'rich']);
    Route::get('param', [PostController::class, 'param']);
    Route::get('/', [PostController::class, 'list']);
    Route::get('{id}', [PostController::class, 'find']);
    Route::put('{post:id}/signal', [PostController::class, 'signal'])->name('api.cms.signal');
});
