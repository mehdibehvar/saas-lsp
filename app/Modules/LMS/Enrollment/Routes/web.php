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

use App\Modules\LMS\Enrollment\Http\Controllers\EnrollmentController;
use App\Modules\LMS\Enrollment\Http\Controllers\ExportEnrollmentController;
use App\Modules\LMS\Enrollment\Http\Controllers\FreeEnrollmentController;
use App\Modules\LMS\Enrollment\Http\Controllers\ImportEnrollmentController;
use App\Modules\LMS\Enrollment\Http\Controllers\UserEnrollmentController;
use Illuminate\Support\Facades\Route;

Route::prefix('me/enrollment')->name('me.enrollment.')->group(static function (): void {
    Route::get('list', [UserEnrollmentController::class, 'list'])->name('list');
    Route::get('stats', [UserEnrollmentController::class, 'stats'])->name('stats');
    //    Route::get('invoice', [UserEnrollmentController::class, 'invoice'])->name('invoice');
    Route::post('{product:id}/enroll-freely', [UserEnrollmentController::class, 'enrollFreely'])->name('enroll-freely');
});

Route::prefix('course')->name('course.')->group(static function (): void {
    Route::get('{product:slug}/start', [UserEnrollmentController::class, 'start'])->name('start');
    Route::get('{product:slug}/resume', [UserEnrollmentController::class, 'resume'])->name('resume');
    Route::get('{product:slug}/c-{chapterId}/start', [UserEnrollmentController::class, 'startChapter'])->name('chapter');
    Route::get('{product:slug}/c-{chapterId}/i-{itemId}', [UserEnrollmentController::class, 'startItem'])->name('item');
    Route::put('{product:slug}/{itemId}/complete', [UserEnrollmentController::class, 'completeItem'])->name('complete-item');
    Route::get('{product:slug}/chapters', [UserEnrollmentController::class, 'chapters'])->name('chapters');
});

Route::prefix('lms/enrollment')->name('lms.enrollment.')->group(static function (): void {
    Route::get('list', [EnrollmentController::class, 'list'])->name('list');
    Route::put('{enrollment:id}/update-activation', [EnrollmentController::class, 'updateActivation'])->name('update-activation');
    Route::put('{enrollment:id}/transfer-enrollment', [EnrollmentController::class, 'transferEnrollment'])->name('transfer');
    Route::put('{enrollment:id}/toggle-active', [EnrollmentController::class, 'toggleActive'])->name('toggle-active');
    Route::put('{enrollment:id}/emergency-refund', [EnrollmentController::class, 'emergencyRefund'])->name('emergency-refund');
    Route::post('enroll-chapter-freely', [FreeEnrollmentController::class, 'enrollChapterFreely'])->name('enroll-chapter-freely');
    Route::post('gift', [FreeEnrollmentController::class, 'gift'])->name('gift');
    Route::post('free', [FreeEnrollmentController::class, 'enrollFreely'])->name('free');
    Route::get('import', [ImportEnrollmentController::class, 'importFrom'])->name('import');
    Route::post('import', [ImportEnrollmentController::class, 'import']);
    Route::get('export', [ExportEnrollmentController::class, 'export'])->name('export');
});
