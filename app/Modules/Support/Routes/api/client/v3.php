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

use App\Modules\Support\Http\Controllers\API\V3\Client\CommunityController;
use App\Modules\Support\Http\Controllers\API\V3\Client\TopicController;
use Illuminate\Support\Facades\Route;

Route::prefix('topic')->name('topic.')->group(static function (): void {
    Route::get('/', [TopicController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [TopicController::class, 'show'])->name('show');
});

Route::prefix('community')->name('topic.')->group(static function (): void {
    Route::get('/', [CommunityController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [CommunityController::class, 'show'])->name('show');
});
