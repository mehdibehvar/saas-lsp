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

use App\Core\Brand\Http\Controllers\BrandController;
use Illuminate\Support\Facades\Route;

Route::prefix('core/brand')->name('core.brand.')->group(static function (): void {
    Route::get('list', [BrandController::class, 'list'])->name('list');
    Route::get('add', [BrandController::class, 'add'])->name('add');
    Route::get('{id}/edit', [BrandController::class, 'edit'])->name('edit');
});
