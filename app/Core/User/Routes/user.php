<?php

use App\Core\User\Http\Controllers\AuthenticationController;
use App\Core\User\Http\Controllers\UserController;
use App\Http\Middleware\DashAuthMiddleware;
use Illuminate\Support\Facades\Route;

Route::prefix('me')->name('me.')->group(function () {
    Route::get('profile', [UserController::class, 'me'])->name('profile');
});

Route::prefix('core/user')->name('core.user.')->group(function () {
    Route::get('list', [UserController::class, 'list'])->name('list');
    Route::post('create', [UserController::class, 'create'])->name('create');
    Route::get('login-as={user:id}', [UserController::class, 'loginAsAnotherUser'])->name('login-as');
    Route::get('login-as-yourself', [UserController::class, 'loginAsYourself'])->name('login-as-yourself');
    Route::put('update-password', [UserController::class, 'updatePassword'])->name('update-password');
    Route::put('update-info', [UserController::class, 'updateInfo'])->name('update-info');
});

Route::view('login', 'pages.auth.login')->name('auth.login.form')->middleware('guest');
Route::get('verify', [AuthenticationController::class, 'verifyForm'])->name('auth.verify-form')->middleware('guest');
Route::view('password-reset', 'pages.auth.reset')
    ->withoutMiddleware(DashAuthMiddleware::class)
    ->middleware('guest')->name('auth.reset.password');
Route::get('password-reset-form', [AuthenticationController::class, 'passwordResetForm'])
    ->middleware('auth')->name('auth.reset.form');

Route::prefix('core/auth')->name('auth.')->group(function () {
    Route::post('login', [AuthenticationController::class, 'login'])->name('login')->middleware('guest');
    Route::post('register', [AuthenticationController::class, 'register'])->name('register')->middleware('guest');
    Route::post('verify-otp', [AuthenticationController::class, 'verifyOTP'])->name('verify-otp')->middleware('guest');
    Route::post('send-otp', [AuthenticationController::class, 'sendOTP'])->name('send-otp')->middleware('guest');
    Route::get('logout', [AuthenticationController::class, 'logout'])->name('logout')->middleware('auth');

    Route::post('do-reset-password', [AuthenticationController::class, 'doReset'])
        ->middleware('auth')->name('do-reset');

    Route::get('redirect', [AuthenticationController::class, 'redirect'])->name('redirect')->middleware('guest');
    Route::get('google-callback', [AuthenticationController::class, 'googleCallback'])->name('google-redirect')->middleware('guest');
    Route::get('github-callback', [AuthenticationController::class, 'githubCallback'])->name('github-redirect')->middleware('guest');
    Route::get('linkedin-callback', [AuthenticationController::class, 'linkedinCallback'])->name('linkedin-redirect')->middleware('guest');
});
