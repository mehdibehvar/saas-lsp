<?php

use App\Core\User\Http\Controllers\API\V1\UserRequestsController;
use App\Core\User\Http\Controllers\API\V1\UserController as ApiUserController;
use App\Core\User\Http\Controllers\API\V1\UsersController;
use App\Core\User\Http\Controllers\AuthenticationController;
use App\Modules\LMS\Enrollment\Http\Controllers\API\EnrollmentController;
use App\Modules\LMS\Enrollment\Http\Controllers\API\ChapterEnrollmentController;
use App\Core\User\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('user')->middleware('auth:sanctum')->group(function () {
    Route::get('rich', [ApiUserController::class, 'rich']);
    Route::get('me', [ApiUserController::class, 'me']);
    Route::put('', [ApiUserController::class, 'update']);
    Route::get('enrollments', [EnrollmentController::class, 'getEnrollments']);
    Route::get('chapter-enrollments', [ChapterEnrollmentController::class, 'getUserChapterEnrollments']);
    Route::get('stats', [ApiUserController::class, 'getStats']);
    Route::put('resume-banner', [ApiUserController::class, 'uploadResumeBanner']);
    Route::put('update-password', [UserController::class, 'updatePassword'])->name('update-password');
    Route::put('upload-profile-image', [ApiUserController::class, 'uploadProfileImage']);

    Route::put('send-otp-for-mobile-number', [ApiUserController::class, 'sendOtpForMobileNumber']);
    Route::put('verify-mobile-verification-code', [ApiUserController::class, 'verifyCodeForUpdatingMobileNumber']);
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
    Route::get('', [ApiUserController::class, 'list'])->name('api.users.list');
    Route::get('{id}', [ApiUserController::class, 'find']);
});

/*Route::prefix('auth')->name('api.auth.')->group(function () {
    Route::post('login', [AuthenticationController::class, 'login'])
        ->name('login')->middleware('guest');

    Route::post('register', [AuthenticationController::class, 'register'])
        ->name('register')->middleware('guest');

    Route::post('mobile-update', [AuthenticationController::class, 'mobileUpdate'])
        ->name('mobile-update')->middleware('auth:sanctum');

    Route::post('email-update', [AuthenticationController::class, 'emailUpdate'])
        ->name('email-update')->middleware('auth:sanctum');

    Route::post('verify-otp', [AuthenticationController::class, 'verifyOTP'])
        ->name('verify-otp')->middleware('guest');

    Route::post('send-otp', [AuthenticationController::class, 'sendOTP'])
        ->name('send-otp')->middleware('guest');

    Route::post('reset-password', [AuthenticationController::class, 'doReset'])
        ->name('reset-password')->middleware('auth:sanctum');

    Route::get('logout', [AuthenticationController::class, 'logout'])
        ->name('logout')->middleware('auth:sanctum');

    Route::get('methods', [AuthenticationController::class, 'getAuthMethod'])
        ->name('auth-methods');
});*/
