<?php

use App\Core\Authentication\Http\Controllers\AuthController;
use App\Core\Authentication\Http\Controllers\PasswordResetController;
use App\Core\Authentication\Http\Controllers\UserInformationController;
use App\Core\Authentication\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->name('api.auth.')->group(function () {
    Route::post('pre/login', [AuthController::class, 'preLogin'])
        ->name('pre.login')
        ->middleware('guest');

    Route::post('login', [AuthController::class, 'login'])
        ->name('login')
        ->middleware('guest');

    Route::post('register', [AuthController::class, 'register'])
        ->name('register')
        ->middleware('guest');

    Route::post('login-or-register', [AuthController::class, 'loginOrRegister'])
        ->name('loginOrRegister')
        ->middleware('guest');

    Route::get('logout', [AuthController::class, 'logout'])
        ->name('logout')
        ->middleware('auth:sanctum');
});

Route::prefix('auth')->name('api.auth.')->group(function () {
    Route::post('reset-password/verify', [PasswordResetController::class, 'verifyRequest'])
        ->name('reset-password.verify')
        ->middleware('guest');

    Route::post('reset-password', [PasswordResetController::class, 'reset'])
        ->name('reset-password.reset')
        ->middleware('auth:sanctum');
});

Route::prefix('auth')->name('api.auth.')->group(function () {
    Route::post('send/verification-code', [VerificationController::class, 'send'])
        ->name('send.verification.code');

    Route::post('verification-fields/verify', [VerificationController::class, 'verify'])
        ->name('verify.verification.code')
        ->middleware('auth:sanctum');
});

Route::prefix('auth')->group(function () {
    Route::post('mobile/update', [UserInformationController::class, 'mobileUpdate'])
        ->middleware('auth:sanctum');

    Route::post('email/update', [UserInformationController::class, 'emailUpdate'])
        ->middleware('auth:sanctum');
});
