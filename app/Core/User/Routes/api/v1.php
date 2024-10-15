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
use App\Core\User\Http\Controllers\Authentication\AuthController;
use App\Core\User\Http\Controllers\Authentication\PasswordResetController;
use App\Core\User\Http\Controllers\Authentication\UserInformationController as UserInformationControllerAlias;
use App\Core\User\Http\Controllers\Authentication\VerificationController;
use App\Core\User\Http\Controllers\UserUpdateController;
use App\Modules\LMS\Enrollment\Http\Controllers\API\ChapterEnrollmentController;
use App\Modules\LMS\Enrollment\Http\Controllers\API\EnrollmentController;
use Illuminate\Support\Facades\Route;

Route::prefix('user')
    ->middleware('auth:sanctum')
    ->middleware('throttle:20')
    ->group(static function (): void {
        Route::get('rich', [UserInformationController::class, 'rich']);
        Route::get('me', [UserInformationController::class, 'getCurrentUserData'])
            ->middleware('throttle:60');
        Route::put('', [UserActionController::class, 'update']);
        Route::get('enrollments', [EnrollmentController::class, 'getEnrollments']);
        Route::get('chapter-enrollments', [ChapterEnrollmentController::class, 'getUserChapterEnrollments']);
        Route::get('stats', [UserInformationController::class, 'getStats']);
        //    Route::put('resume-banner', [UserActionController::class, 'uploadResumeBanner']);
        Route::put('update-password', [UserUpdateController::class, 'updatePassword'])
            ->name('update-password');
        //    Route::put('upload-profile-image', [UserActionController::class, 'uploadProfileImage']);

        Route::put('send-otp-for-mobile-number', [UserActionController::class, 'sendOtpForMobileNumber']);
        Route::put('verify-mobile-verification-code', [UserActionController::class, 'verifyCodeForUpdatingMobileNumber']);
    });

Route::prefix('user/resume')
    ->middleware('throttle:20')
    ->group(static function (): void {
        Route::get('{user:slug}', [UserResumeController::class, 'resume']);
    });

// From Authentication routes
Route::prefix('auth')
    ->name('api.auth.')
    ->middleware('throttle:15')
    ->group(static function (): void {
        Route::post('pre/login', [AuthController::class, 'preLogin'])
            ->name('pre.login')
            ->middleware('guest');

        Route::post('login', [AuthController::class, 'login'])
            ->name('login')
            ->middleware('guest', 'throttle:10,1');

        Route::post('register', [AuthController::class, 'register'])
            ->name('register')
            ->middleware('guest', 'throttle:10,1');

        Route::post('login-or-register', [AuthController::class, 'loginOrRegister'])
            ->name('loginOrRegister')
            ->middleware(['guest', 'throttle:10,1'])
        ;

        Route::get('logout', [AuthController::class, 'logout'])
            ->name('logout')
            ->middleware('auth:sanctum');
    });

Route::prefix('auth')
    ->middleware('throttle:5,1')
    ->name('api.auth.')
    ->group(static function (): void {
        Route::post('reset-password/verify', [PasswordResetController::class, 'verifyRequest'])
            ->name('reset-password.verify')
            ->middleware('guest');

        Route::post('reset-password', [PasswordResetController::class, 'reset'])
            ->name('reset-password.reset')
            ->middleware('auth:sanctum');
    });

Route::prefix('auth')
    ->middleware('throttle:5,1')
    ->name('api.auth.')
    ->group(static function (): void {
        Route::post('send/verification-code', [VerificationController::class, 'send'])
            ->name('send.verification.code');

        Route::post('verification-fields/verify', [VerificationController::class, 'verify'])
            ->name('verify.verification.code')
            ->middleware('auth:sanctum');
    });

Route::prefix('auth')
    ->middleware(['auth:sanctum', 'throttle:20'])
    ->group(static function (): void {
        Route::post('mobile/update', [UserInformationControllerAlias::class, 'mobileUpdate']);

        Route::post('email/update', [UserInformationControllerAlias::class, 'emailUpdate']);
    });
