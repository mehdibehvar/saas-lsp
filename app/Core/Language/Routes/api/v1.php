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

use App\Core\Language\Http\Controllers\V1\Client\LanguageApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(static function (): void {
    Route::prefix('client')->group(static function (): void {
        Route::get('language', [LanguageApiController::class, 'index']);
        Route::get('language/images', [LanguageApiController::class, 'getMultiLangImages']);
    });
});
