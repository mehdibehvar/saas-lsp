<?php

declare(strict_types=1);

use App\Core\User\Entities\User;
use App\Core\User\Http\Controllers\API\V1\UserActionController;
use App\Core\User\Http\Controllers\API\V1\UserInformationController;
use App\Core\User\Http\Controllers\API\V1\UserRequestsController;
use App\Core\User\Http\Controllers\API\V1\UserResumeController;
use App\Core\User\Http\Controllers\API\V1\UsersController;
use App\Core\User\Http\Controllers\UserController;
use App\Modules\LMS\Enrollment\Http\Controllers\API\ChapterEnrollmentController;
use App\Modules\LMS\Enrollment\Http\Controllers\API\EnrollmentController;
use Illuminate\Support\Facades\Route;

Route::prefix('user')->middleware('auth:sanctum')->group(function () {
    Route::get('rich', [UserInformationController::class, 'rich']);
    Route::get('me', [UserInformationController::class, 'getCurrentUserData']);
    Route::put('', [UserActionController::class, 'update']);
    Route::get('enrollments', [EnrollmentController::class, 'getEnrollments']);
    Route::get('chapter-enrollments', [ChapterEnrollmentController::class, 'getUserChapterEnrollments']);
    Route::get('stats', [UserInformationController::class, 'getStats']);
    Route::put('resume-banner', [UserActionController::class, 'uploadResumeBanner']);
    Route::put('update-password', [UserController::class, 'updatePassword'])->name('update-password');
    Route::put('upload-profile-image', [UserActionController::class, 'uploadProfileImage']);

    Route::put('send-otp-for-mobile-number', [UserActionController::class, 'sendOtpForMobileNumber']);
    Route::put('verify-mobile-verification-code', [UserActionController::class, 'verifyCodeForUpdatingMobileNumber']);
});

Route::prefix('users')->group(function () {
    Route::post('verify/mobile', [UsersController::class, 'verifyMobile']);
    Route::post('change/password', [UsersController::class, 'changePassword']);
    Route::post('change/email', [UsersController::class, 'changeEmail']);
    Route::post('set-roles', [UsersController::class, 'setRoles']);
});

Route::prefix('app')->group(function () {
    Route::post('request/add-and-verify', [UserRequestsController::class, 'addAndVerify']);
    Route::get('create-new-user', [UsersController::class, 'create']);
});

Route::prefix('users')->group(function () {
    Route::get('', [UserInformationController::class, 'list'])
        ->can('viewAny', User::class)
        ->name('api.users.list');

    Route::get('{id}', [UserInformationController::class, 'find'])
        ->can('view', User::class)
        ->name('api.users.find');
});

Route::prefix('user/resume')->group(function () {
    Route::get('{user:slug}', [UserResumeController::class, 'resume']);
});
