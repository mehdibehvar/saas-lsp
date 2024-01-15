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

use App\Modules\LMS\Enrollment\Http\Controllers\API\V3\Client\EnrollmentController;
use App\Modules\LMS\Enrollment\Http\Controllers\API\V3\Client\EnrollmentLogController;
use Illuminate\Support\Facades\Route;

Route::prefix('enrollment')->name('enrollment.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [EnrollmentController::class, 'index'])->name('index');
    Route::get('/{id}', [EnrollmentController::class, 'show'])->name('show');
});
// Route::prefix('enrollment-log')->name('enrollment-log.')->middleware('auth:api')->group(function () {
//    Route::get('/', [EnrollmentLogController::class, 'index'])->name('index');
//    Route::get('/{id}', [EnrollmentLogController::class, 'show'])->name('show');
// });
