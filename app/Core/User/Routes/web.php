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

use App\Core\User\Entities\User;
use App\Core\User\Http\Controllers\Authentication\AuthController;
use App\Core\User\Http\Controllers\Authentication\PasswordResetController;
use App\Core\User\Http\Controllers\Authentication\UserInformationController;
use App\Core\User\Http\Controllers\Authentication\VerificationController;
use App\Core\User\Http\Controllers\ResumeController;
use App\Core\User\Http\Controllers\UserAddressController;
use App\Core\User\Http\Controllers\UserController;
use App\Core\User\Http\Controllers\UserUpdateController;
use App\Http\Middleware\CheckIfLoginAsUserIsNotPlatformOwner;
use Illuminate\Support\Facades\Route;

Route::prefix('me')
    ->name('me.')
    ->middleware('throttle:20')
    ->group(static function (): void {
        Route::get('profile', [UserController::class, 'getProfile'])
            ->name('profile')
        ;
    });

Route::prefix('core/user')
    ->name('core.user.')
    ->group(static function (): void {
        Route::get('get-for-select', [UserController::class, 'getForSelect'])
            ->can('getForSelect', User::class)
            ->name('getForSelect')
        ;
        Route::middleware('throttle:20')->group(static function (): void {
            Route::get('list', [UserController::class, 'list'])
                ->can('viewAny', User::class)
                ->name('list')
            ;

            Route::post('create', [UserController::class, 'create'])
                ->can('create', User::class)
                ->name('create')
            ;

            Route::get('login-as={user:id}', [UserController::class, 'loginAsAnotherUser'])
                ->can('login-as-another', User::class)
                ->name('login-as')
            ;

            Route::get('login-as-yourself', [UserController::class, 'loginAsYourself'])
                ->can('loginAsYourself', User::class)
                ->name('login-as-yourself')
            ;

            Route::get('import', [UserController::class, 'importFrom'])
                ->name('import')
            ;

            Route::post('import', [UserController::class, 'import']);

            Route::put('update-password', [UserUpdateController::class, 'updatePassword'])
                ->name('update-password')
            ;

            Route::put('update-info', [UserUpdateController::class, 'updateInfo'])
                ->name('update-info')
            ;

            Route::put('update-mobile', [UserUpdateController::class, 'updateMobile'])
                ->name('update-mobile')
            ;

            Route::put('update-mobile-directly', [UserUpdateController::class, 'updateMobileDirectly'])
                ->name('update-mobile-directly')
            ;

            Route::put('update-password-directly', [UserUpdateController::class, 'updatePasswordDirectly'])
                ->name('update-password-directly')
            ;

            Route::put('update-email-directly', [UserUpdateController::class, 'updateEmailDirectly'])
                ->name('update-email-directly')
            ;

            Route::put('update-name-directly', [UserUpdateController::class, 'updateNameDirectly'])
                ->name('update-name-directly')
            ;

            Route::put('update-verification-info', [UserUpdateController::class, 'updateVerificationInfo'])
                ->name('update-verification-info')
            ;

            Route::put('update-address', [UserAddressController::class, 'update'])
                ->name('update-address')
            ;
        });
    });

Route::prefix('core/user/resume')
    ->name('core.user.resume.')
    ->middleware('throttle:20')
    ->group(static function (): void {
        Route::get('{user:id}', [ResumeController::class, 'form'])
            ->name('form')
        ;
        Route::post('{user:id}', [ResumeController::class, 'save'])
            ->name('save')
        ;
    });

// From Authentication routes
Route::name('auth.')
    ->middleware('throttle:15')
    ->group(static function (): void {
        Route::get('login', [AuthController::class, 'screen'])
            ->name('login.form')
            ->middleware('guest')
        ;

        Route::post('pre/login', [AuthController::class, 'preLogin'])
            ->name('pre.login')
            ->middleware('guest')
        ;

        Route::post('login', [AuthController::class, 'login'])
            ->name('login')
            ->middleware('guest')
        ;

        Route::post('register', [AuthController::class, 'register'])
            ->name('register')
            ->middleware('guest')
        ;

        Route::post('login-or-register', [AuthController::class, 'loginOrRegister'])
            ->name('loginOrRegister')
            ->middleware('guest')
        ;

        Route::get('logout', [AuthController::class, 'logout'])
            ->middleware('auth')
            ->name('logout')
        ;
    });

Route::name('verification.')
    ->middleware('throttle:15')
    ->group(static function (): void {
        Route::post('send/verification-code', [VerificationController::class, 'send'])
            ->name('send.code')
        ;

        Route::get('verification-fields/verify', [VerificationController::class, 'form'])
            ->name('fields.form')
            ->middleware('auth')
        ;

        Route::post('verification-fields/verify', [VerificationController::class, 'verify'])
            ->name('fields.verify')
            ->middleware('auth')
        ;
    });

Route::name('auth.')
    ->middleware('throttle:15')
    ->group(static function (): void {
        Route::get('reset-password', [PasswordResetController::class, 'requestForm'])
            ->name('reset-password.request')
            ->middleware('guest')
        ;

        Route::post('reset-password/verify', [PasswordResetController::class, 'verifyRequest'])
            ->name('reset-password.verify')
            ->middleware('guest')
        ;

        Route::get('reset-password/form', [PasswordResetController::class, 'resetForm'])
            ->name('reset-password.form')
            ->middleware('auth')
        ;

        Route::post('reset-password', [PasswordResetController::class, 'reset'])
            ->name('reset-password')
            ->middleware('auth')
        ;
    });

Route::name('auth.')
    ->middleware(['auth', 'throttle:20'])
    ->group(static function (): void {
        Route::post('mobile/update', [UserInformationController::class, 'mobileUpdate'])
            ->name('mobile.update')
        ;

        Route::post('email/update', [UserInformationController::class, 'emailUpdate'])
            ->name('email.update')
        ;
    });
