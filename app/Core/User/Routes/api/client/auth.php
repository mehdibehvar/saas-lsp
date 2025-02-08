<?php

declare(strict_types=1);

use App\Core\User\Http\Controllers\API\V3\Client\AccessTokenController;
use App\Core\User\Http\Controllers\API\V3\Client\AccountSetupController;
use App\Core\User\Http\Controllers\API\V3\Client\AuthController;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;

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
            });

        Route::post('/check-exists', [AccountSetupController::class, 'checkExists'])->name('checkExists');
    });

Route::prefix('access-token')
    ->name('access-token.')
    ->middleware(['auth:api', 'throttle:20'])
    ->group(static function (): void {
        Route::post('logout', [AccessTokenController::class, 'logout'])->name('logout');
    });
