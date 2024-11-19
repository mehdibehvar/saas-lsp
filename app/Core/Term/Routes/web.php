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

use App\Core\Term\Http\Controllers\TermController;
use Illuminate\Support\Facades\Route;

Route::prefix('core/term')->name('core.term.')->group(static function (): void {
    Route::get('list', [TermController::class, 'list'])->name('list');
    Route::post('create', [TermController::class, 'create'])->name('create');
    Route::get('{term}/edit', [TermController::class, 'edit'])->name('edit');
    Route::post('{term}/update', [TermController::class, 'update'])->name('update');
    Route::post('{term}/delete', [TermController::class, 'delete'])->name('delete');
    Route::get('get-for-select', [TermController::class, 'getForSelect'])->name('getForSelect');
});
