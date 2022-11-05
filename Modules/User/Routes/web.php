<?php

use Illuminate\Support\Facades\Route;
use Modules\User\Http\Controllers\Web\AuthenticationController;
use Modules\User\Http\Controllers\Web\UserRequestsController;
use Modules\User\Http\Controllers\Web\UsersController;

Route::get('app/users', [UsersController::class, 'list']);
Route::get('app/requests', [UserRequestsController::class, 'list']);
Route::post('app/request/add-and-verify', [UserRequestsController::class, 'addAndVerify']);
Route::post('app/create-new-user', [UsersController::class, 'createNewUser']);
Route::get('mobile-fixer', [UsersController::class, 'fixMobile']);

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
