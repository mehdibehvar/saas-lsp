<?php

declare(strict_types=1);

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

use App\Core\User\Http\Controllers\API\V1\UserActionController;
use App\Core\User\Http\Controllers\API\V1\UserInformationController;
use App\Core\User\Http\Controllers\API\V1\UserResumeController;
use App\Core\User\Http\Controllers\UserUpdateController;
use App\Modules\LMS\Enrollment\Http\Controllers\API\ChapterEnrollmentController;
use App\Modules\LMS\Enrollment\Http\Controllers\API\EnrollmentController;
use Illuminate\Support\Facades\Route;

Route::prefix('user')->middleware('auth:sanctum')->group(static function (): void {
    Route::get('rich', [UserInformationController::class, 'rich']);
    Route::get('me', [UserInformationController::class, 'getCurrentUserData']);
    Route::put('', [UserActionController::class, 'update']);
    Route::get('enrollments', [EnrollmentController::class, 'getEnrollments']);
    Route::get('chapter-enrollments', [ChapterEnrollmentController::class, 'getUserChapterEnrollments']);
    Route::get('stats', [UserInformationController::class, 'getStats']);
    //    Route::put('resume-banner', [UserActionController::class, 'uploadResumeBanner']);
    Route::put('update-password', [UserUpdateController::class, 'updatePassword'])->name('update-password');
    //    Route::put('upload-profile-image', [UserActionController::class, 'uploadProfileImage']);

    Route::put('send-otp-for-mobile-number', [UserActionController::class, 'sendOtpForMobileNumber']);
    Route::put('verify-mobile-verification-code', [UserActionController::class, 'verifyCodeForUpdatingMobileNumber']);
});

Route::prefix('user/resume')->group(static function (): void {
    Route::get('{user:slug}', [UserResumeController::class, 'resume']);
});
