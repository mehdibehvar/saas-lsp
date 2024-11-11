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

use App\Modules\Shop\Http\Controllers\API\V3\Admin\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('product')->name('product.')->group(static function (): void {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [ProductController::class, 'show'])->name('show');
});
