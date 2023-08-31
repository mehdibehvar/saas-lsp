<?php

use App\Core\Authentication\Http\Controllers\AuthController;
use App\Core\Authentication\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

Route::name('auth.')->group(function () {
    Route::view('login', 'pages.auth.index')
        ->name('login.form')
        ->middleware('guest');

    Route::post('login', [AuthController::class, 'login'])
        ->name('login')
        ->middleware('guest');

    Route::post('register', [AuthController::class, 'register'])
        ->name('register')
        ->middleware('guest');

    Route::get('verify', [VerificationController::class, 'screen'])
        ->name('verify.form')
        ->middleware('auth');

    Route::post('verify', [VerificationController::class, 'verify'])
        ->name('verify.otp')
        ->middleware('auth');

    Route::post('send/verification-code', [VerificationController::class, 'send'])
        ->name('send.otp');

    Route::view('password-reset', 'pages.auth.reset')
        ->name('reset.password')
        ->middleware('guest');

    Route::get('password-reset-form', [])
        ->name('reset.form')
        ->middleware('auth');

    Route::post('do-reset-password', [])
        ->name('do-reset')
        ->middleware('auth');

    Route::post('mobile/update', [])
        ->name('mobile.update')
        ->middleware('auth');

    Route::post('email/update', [])
        ->name('email.update')
        ->middleware('auth');

    Route::get('logout', [AuthController::class, 'logout'])
        ->name('logout')
        ->middleware('auth');
});
