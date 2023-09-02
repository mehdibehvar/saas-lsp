<?php

use App\Modules\LMS\Enrollment\Http\Controllers\EnrollmentController;
use App\Modules\LMS\Enrollment\Http\Controllers\UserEnrollmentController;
use Illuminate\Support\Facades\Route;

Route::prefix('me/enrollment')->name('me.enrollment.')->group(function () {
    Route::get('list', [UserEnrollmentController::class, 'list'])->name('list');
    Route::get('{enrollment:id}/home', [UserEnrollmentController::class,'home'])->name('home');
    Route::get('stats', [UserEnrollmentController::class, 'stats'])->name('stats');
    Route::get('invoice', [UserEnrollmentController::class, 'invoice'])->name('invoice');
    Route::get('{product:id}/chapter/{chapterId}/item/{itemId}/screen', [UserEnrollmentController::class, 'screen'])->name('screen');
    Route::put('{product:id}/complete/{itemId}', [UserEnrollmentController::class, 'completeItem'])->name('complete-item');
    Route::get('{product:slug}/chapters', [UserEnrollmentController::class, 'chapters'])->name('chapters');
});

Route::prefix('lms/assessment')->name('lms.enrollment.')->group(function () {
    Route::get('list', [EnrollmentController::class, 'index'])->name('list');
    Route::put('{enrollment:id}/update-activation', [EnrollmentController::class, 'updateActivation'])->name('update-activation');
    Route::put('{enrollment:id}/transfer-enrollment', [EnrollmentController::class, 'transferEnrollment'])->name('transfer');
    Route::post('enroll-chapter-freely', [EnrollmentController::class, 'enrollChapterFreely'])->name('enroll-chapter-freely');
    Route::post('add-certification', [EnrollmentController::class, 'addCertificate'])->name('add-certification');
    Route::post('gift', [EnrollmentController::class, 'gift'])->name('gift');
    Route::post('free', [EnrollmentController::class, 'enrollFreely'])->name('free');
    Route::put('{enrollment:id}/emergency-refund', [EnrollmentController::class, 'emergencyRefund'])->name('emergency-refund');
    Route::get('import', [EnrollmentController::class, 'importFrom'])->name('import');
    Route::post('import', [EnrollmentController::class, 'import']);
});
