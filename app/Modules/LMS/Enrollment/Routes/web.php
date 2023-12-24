<?php

declare(strict_types=1);

use App\Modules\LMS\Enrollment\Http\Controllers\EnrollmentController;
use App\Modules\LMS\Enrollment\Http\Controllers\EnrollmentImportController;
use App\Modules\LMS\Enrollment\Http\Controllers\UserEnrollmentController;
use App\Modules\LMS\Enrollment\Http\Controllers\FreeEnrollmentController;
use Illuminate\Support\Facades\Route;

Route::prefix('me/enrollment')->name('me.enrollment.')->group(function () {
    Route::get('list', [UserEnrollmentController::class, 'list'])->name('list');
    Route::get('stats', [UserEnrollmentController::class, 'stats'])->name('stats');
    Route::get('invoice', [UserEnrollmentController::class, 'invoice'])->name('invoice');
    Route::post('{product:id}/enroll-freely', [UserEnrollmentController::class, 'enrollFreely'])->name('enroll-freely');
});

Route::prefix('course')->name('course.')->group(function () {
    Route::get('{product:slug}/start', [UserEnrollmentController::class, 'start'])->name('start');
    Route::get('{product:slug}/c-{chapterId}/start', [UserEnrollmentController::class, 'startChapter'])->name('chapter');
    Route::get('{product:slug}/c-{chapterId}/i-{itemId}', [UserEnrollmentController::class, 'startItem'])->name('item');
    Route::put('{product:slug}/{itemId}/complete', [UserEnrollmentController::class, 'completeItem'])->name('complete-item');
    Route::get('{product:slug}/chapters', [UserEnrollmentController::class, 'chapters'])->name('chapters');
});

Route::prefix('lms/enrollment')->name('lms.enrollment.')->group(function () {
    Route::get('list', [EnrollmentController::class, 'index'])->name('list');
    Route::put('{enrollment:id}/update-activation', [EnrollmentController::class, 'updateActivation'])->name('update-activation');
    Route::put('{enrollment:id}/transfer-enrollment', [EnrollmentController::class, 'transferEnrollment'])->name('transfer');
    Route::put('{enrollment:id}/toggle-active', [EnrollmentController::class, 'toggleActive'])->name('toggle-active');
    Route::post('enroll-chapter-freely', [FreeEnrollmentController::class, 'enrollChapterFreely'])->name('enroll-chapter-freely');
    Route::post('gift', [FreeEnrollmentController::class, 'gift'])->name('gift');
    Route::post('free', [FreeEnrollmentController::class, 'enrollFreely'])->name('free');
    Route::put('{enrollment:id}/emergency-refund', [FreeEnrollmentController::class, 'emergencyRefund'])->name('emergency-refund');
    Route::get('import', [EnrollmentImportController::class, 'importFrom'])->name('import');
    Route::post('import', [EnrollmentImportController::class, 'import']);
});
