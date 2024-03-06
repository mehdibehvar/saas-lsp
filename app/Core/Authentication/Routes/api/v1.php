<?php

declare (strict_types = 1);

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

use App\Core\Authentication\Http\Controllers\AuthController;
use App\Core\Authentication\Http\Controllers\PasswordResetController;
use App\Core\Authentication\Http\Controllers\UserInformationController;
use App\Core\Authentication\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->name('api.auth.')->group(static function (): void {
    Route::post('pre/login', [AuthController::class, 'preLogin'])
        ->name('pre.login')
        ->middleware('guest')
    ;

    Route::post('login', [AuthController::class, 'login'])
        ->name('login')
        ->middleware('guest', 'throttle:10,1')
    ;

    Route::post('register', [AuthController::class, 'register'])
        ->name('register')
        ->middleware('guest', 'throttle:10,1')
    ;

    Route::post('login-or-register', [AuthController::class, 'loginOrRegister'])
        ->name('loginOrRegister', 'throttle:10,1')
        ->middleware('guest')
    ;

    Route::get('logout', [AuthController::class, 'logout'])
        ->name('logout')
        ->middleware('auth:sanctum')
    ;
});

Route::prefix('auth')
    ->middleware('throttle:5,1')
    ->name('api.auth.')
    ->group(static function (): void {
        Route::post('reset-password/verify', [PasswordResetController::class, 'verifyRequest'])
            ->name('reset-password.verify')
            ->middleware('guest')
        ;

        Route::post('reset-password', [PasswordResetController::class, 'reset'])
            ->name('reset-password.reset')
            ->middleware('auth:sanctum')
        ;
    });

Route::prefix('auth')
    ->middleware('throttle:5,1')
    ->name('api.auth.')
    ->group(static function (): void {
        Route::post('send/verification-code', [VerificationController::class, 'send'])
            ->name('send.verification.code')
        ;

        Route::post('verification-fields/verify', [VerificationController::class, 'verify'])
            ->name('verify.verification.code')
            ->middleware('auth:sanctum')
        ;
    });

Route::prefix('auth')->group(static function (): void {
    Route::post('mobile/update', [UserInformationController::class, 'mobileUpdate'])
        ->middleware('auth:sanctum')
    ;

    Route::post('email/update', [UserInformationController::class, 'emailUpdate'])
        ->middleware('auth:sanctum');
});
