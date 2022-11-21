<?php

use Illuminate\Support\Facades\Route;
use Modules\User\Http\Controllers\Web\AuthenticationController;
use Modules\User\Http\Controllers\Web\UserRequestsController;
use Modules\User\Http\Controllers\Web\UsersController;

Route::prefix('app')->group(function () {
    Route::get('users', [UsersController::class, 'list']);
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

Route::get('test', function () {

//    return front_view('index');

//    return front_asset_url('milad.jpg');

//    return site_url('users');

//    return app_view('module.bpm.reports');

//    return app_asset_url('milad.jpg');

//    return app_url('users');
});
