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

use App\Modules\Marketing\BannerPosition\Http\Controllers\BannerPositionSlidesController;
use Illuminate\Support\Facades\Route;

Route::prefix('marketing/banner-position')->name('marketing.banner-position.')->group(static function (): void {
    Route::prefix('slide')->name('slide.')->group(static function (): void {
        Route::post('save', [BannerPositionSlidesController::class, 'save'])->name('save');
        Route::post('updateOrder', [BannerPositionSlidesController::class, 'updateOrder'])->name('update-order');
        Route::post('{bannerPositionSlide}/delete', [BannerPositionSlidesController::class, 'delete'])->name('delete');
    });
});
