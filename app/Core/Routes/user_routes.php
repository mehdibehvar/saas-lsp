<?php

use Core\User\Http\Controllers\AuthenticationController;
use Core\User\Http\Controllers\UserRequestsController;
use Core\User\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::prefix('core/user')->group(function () {
    Route::get('list', [UserController::class, 'list'])->name('core.user.list');
});

Route::prefix('core/user')->group(function () {
    Route::get('list1', function () {
        return app_view('module.core.user.list');
    })->name('core.user.list');
});

Route::prefix('app')->group(function () {
    Route::get('users', [UserController::class, 'list']);
    Route::get('requests', [UserRequestsController::class, 'list']);
});

Route::prefix('auth')->group(function () {
    Route::get('login', [AuthenticationController::class, 'login'])->middleware('guest');
    Route::get('register', [AuthenticationController::class, 'register'])->middleware('guest');
    Route::get('verify-otp', [AuthenticationController::class, 'verifyOTP'])->middleware('guest');
    Route::get('send-otp', [AuthenticationController::class, 'sendOTP'])->middleware('guest');
    Route::get('logout', [AuthenticationController::class, 'logout'])->middleware('auth');

    Route::get('redirect', [AuthenticationController::class, 'redirect'])->middleware('guest');
    Route::get('google-callback', [AuthenticationController::class, 'googleCallback'])->middleware('guest');
    Route::get('github-callback', [AuthenticationController::class, 'githubCallback'])->middleware('guest');
    Route::get('linkedin-callback', [AuthenticationController::class, 'linkedinCallback'])->middleware('guest');
});
