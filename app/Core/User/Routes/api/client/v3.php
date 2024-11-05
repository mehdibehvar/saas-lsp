<?php

declare(strict_types = 1);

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

use App\Core\User\Http\Controllers\API\V3\Client\AccessTokenController;
use App\Core\User\Http\Controllers\API\V3\Client\AccountSetupController;
use App\Core\User\Http\Controllers\API\V3\Client\AuthController;
use App\Core\User\Http\Controllers\API\V3\Client\ResumeController;
use App\Core\User\Http\Controllers\API\V3\Client\UserController;
use App\Core\User\Http\Controllers\API\V3\Client\UserLastActivityLogController;
use App\Core\User\Http\Controllers\API\V3\Client\UserRequestController;
use App\Core\User\Http\Controllers\API\V3\Client\UserSettingController;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;

Route::prefix('user')
    ->name('user.')
    ->middleware(['auth:sanctum', 'throttle:20'])
    ->group(static function (): void {
        Route::get('/', [UserController::class, 'profile'])->name('profile');
    })
;

Route::prefix('user-setting')
    ->name('user-setting.')
    ->middleware('throttle:20')
    ->group(static function (): void {
        Route::get('/', [UserSettingController::class, 'index'])->name('index');
        Route::get('/{id}/{field?}', [UserSettingController::class, 'show'])->name('show');
        Route::patch('/{id}', [UserSettingController::class, 'signal'])
            ->name('signal')
            ->middleware('auth:api')
        ;
    })
;

Route::prefix('user-request')
    ->name('user-request.')
    ->middleware('throttle:20')
    ->group(static function (): void {
        Route::get('/', [UserRequestController::class, 'index'])->name('index');
        Route::get('/{id}/{field?}', [UserRequestController::class, 'show'])->name('show');
        Route::patch('/{id}', [UserRequestController::class, 'signal'])
            ->name('signal')
            ->middleware('auth:api')
        ;
    })
;
Route::prefix('resume')
    ->name('resume.')
    ->middleware('throttle:20')
    ->group(static function (): void {
        Route::get('/', [ResumeController::class, 'index'])->name('index');
        Route::get('/{id}/{field?}', [ResumeController::class, 'show'])->name('show');
        Route::patch('/{id}', [ResumeController::class, 'signal'])
            ->name('signal')
            ->middleware('auth:api')
        ;
    })
;

Route::prefix('auth')
    ->middleware([
        StartSession::class,
        'throttle:15',
    ])
    ->name('v3.auth.')
    ->group(static function (): void {
        Route::get('/setting', [AuthController::class, 'authSetting'])->name('setting-get');

        Route::post('/send-token', [AuthController::class, 'sendToken'])->name('send-token');

        Route::get('/login', [AuthController::class, 'login'])->name('login-get');
        Route::post('/login', [AuthController::class, 'login'])->name('login');

        Route::post('/register', [AuthController::class, 'register'])->name('register');

        Route::get('/auth', [AuthController::class, 'auth'])->name('auth-get');
        Route::post('/auth', [AuthController::class, 'auth'])->name('auth');

        Route::put('/reset-password', [AccountSetupController::class, 'resetPassword'])->name('resetPassword');

        Route::middleware(['auth:sanctum', 'throttle:20'])
            ->group(static function (): void {
                Route::put('/change-password', [AccountSetupController::class, 'changePassword'])->name('changePassword');
                Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

                Route::put('/onboarding', [AccountSetupController::class, 'onboarding'])->name('onboarding');
            })
        ;

        Route::post('/check-exists', [AccountSetupController::class, 'checkExists'])->name('checkExists');
    })
;

Route::prefix('user-last-activity-log')
    ->name('user-last-activity-log.')
    ->middleware(['auth:api', 'throttle:20'])
    ->group(static function (): void {
        Route::post('/', [UserLastActivityLogController::class, 'store'])->name('store');
    })
;

Route::prefix('access-token')
    ->name('access-token.')
    ->middleware(['auth:api', 'throttle:20'])
    ->group(static function (): void {
        Route::post('logout', [AccessTokenController::class, 'logout'])->name('logout');
    });
