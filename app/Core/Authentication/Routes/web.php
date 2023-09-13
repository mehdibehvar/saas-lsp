<?php

use App\Core\Authentication\Http\Controllers\AuthController;
use App\Core\Authentication\Http\Controllers\PasswordRestController;
use App\Core\Authentication\Http\Controllers\UserInformationController;
use App\Core\Authentication\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

Route::name('auth.')->group(function () {
    Route::get('login', [AuthController::class, 'screen'])
        ->name('login.form')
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
        ->middleware('auth');
});

Route::name('verification.')->group(function () {
    Route::post('send/verification-code', [VerificationController::class, 'send'])
        ->name('send.code');

    Route::get('verification-fields/verify', [VerificationController::class, 'form'])
        ->name('fields.form')
        ->middleware('auth');

    Route::post('verification-fields/verify', [VerificationController::class, 'verify'])
        ->name('fields.verify')
        ->middleware('auth');
});

Route::name('auth.')->group(function () {
    Route::get('reset-password', [PasswordRestController::class, 'requestForm'])
        ->name('reset-password.request')
        ->middleware('guest');

    Route::post('reset-password/verify', [PasswordRestController::class, 'verifyRequest'])
        ->name('reset-password.verify')
        ->middleware('guest');

    Route::get('reset-password/form', [PasswordRestController::class, 'resetForm'])
        ->name('reset-password.form')
        ->middleware('auth');

    Route::post('reset-password', [PasswordRestController::class, 'reset'])
        ->name('reset-password')
        ->middleware('auth');
});

Route::name('auth.')->group(function () {
    Route::post('mobile/update', [UserInformationController::class, 'mobileUpdate'])
        ->name('mobile.update')
        ->middleware('auth');

    Route::post('email/update', [UserInformationController::class, 'emailUpdate'])
        ->name('email.update')
        ->middleware('auth');
});
