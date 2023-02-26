<?php

use App\Modules\LMS\Enrollment\Http\Controllers\EnrollmentController;
use Illuminate\Support\Facades\Route;

Route::prefix('lms/subscription')->name('lms.enrollment.')->group(function () {
    Route::get('list', [EnrollmentController::class, 'index'])->name('list');
    Route::put('{subscription:id}/update-activation', [EnrollmentController::class, 'updateActivation'])->name('update-activation');
    Route::put('{subscription:id}/transfer-enrollment', [EnrollmentController::class, 'transferEnrollment'])->name('transfer');
    Route::post('enroll-chapter-freely', [EnrollmentController::class, 'enrollChapterFreely'])->name('enroll-chapter-freely');
    Route::post('add-certification', [EnrollmentController::class, 'addCertificate'])->name('add-certification');
    Route::post('gift', [EnrollmentController::class, 'gift'])->name('gift');
    Route::post('free', [EnrollmentController::class, 'enrollFreely'])->name('free');
});
