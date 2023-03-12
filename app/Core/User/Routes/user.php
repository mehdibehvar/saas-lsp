<?php

use App\Core\User\Http\Controllers\AuthenticationController;
use App\Core\User\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('test', function () {
    dd(has_access('access', 'publish'));
});

Route::prefix('app/core/user')->group(function () {
    Route::get('list', [UserController::class, 'list'])->name('core.user.list');
    Route::post('create', [UserController::class, 'create'])->name('core.user.create');
    Route::get('login-as={user:id}', [UserController::class, 'loginAsAnotherUser'])->name('core.user.login-as');
    Route::get('login-as-yourself', [UserController::class, 'loginAsYourself'])->name('core.user.login-as-yourself');
});

Route::prefix('app/core/auth')->name('auth.')->group(function () {
    Route::get('login', [AuthenticationController::class, 'loginForm'])->name('login.form');
    Route::post('login', [AuthenticationController::class, 'login'])->name('login')->middleware('guest');
    Route::post('register', [AuthenticationController::class, 'register'])->name('register')->middleware('guest');
    Route::post('verify-otp', [AuthenticationController::class, 'verifyOTP'])->name('verify-otp')->middleware('guest');
    Route::post('send-otp', [AuthenticationController::class, 'sendOTP'])->name('send-otp')->middleware('guest');
    Route::get('logout', [AuthenticationController::class, 'logout'])->name('logout')->middleware('auth');

    Route::get('redirect', [AuthenticationController::class, 'redirect'])->name('redirect')->middleware('guest');
    Route::get('google-callback', [AuthenticationController::class, 'googleCallback'])->name('google-redirect')->middleware('guest');
    Route::get('github-callback', [AuthenticationController::class, 'githubCallback'])->name('github-redirect')->middleware('guest');
    Route::get('linkedin-callback', [AuthenticationController::class, 'linkedinCallback'])->name('linkedin-redirect')->middleware('guest');
});

Route::prefix('auth')->group(function () {
    Route::get('first', function () {
        return app_view('pages.auth.login');
    })->name('auth.first.login');
});
