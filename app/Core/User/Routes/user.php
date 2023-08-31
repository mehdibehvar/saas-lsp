<?php

use App\Core\User\Http\Controllers\AuthenticationController;
use App\Core\User\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Core\User\Http\Controllers\ResumeController;

Route::prefix('me')->name('me.')->group(function () {
    Route::get('profile', [UserController::class, 'me'])->name('profile');
});

Route::prefix('core/user')->name('core.user.')->group(function () {
    Route::get('list', [UserController::class, 'list'])->name('list');
    Route::post('create', [UserController::class, 'create'])->name('create');
    Route::get('login-as={user:id}', [UserController::class, 'loginAsAnotherUser'])->middleware('login-as.is-not.platform-owner')->name('login-as');
    Route::get('login-as-yourself', [UserController::class, 'loginAsYourself'])->name('login-as-yourself');
    Route::put('update-password', [UserController::class, 'updatePassword'])->name('update-password');
    Route::put('update-info', [UserController::class, 'updateInfo'])->name('update-info');
    Route::put('update-position', [UserController::class, 'updatePosition'])->name('update-position');
    Route::put('update-mobile-directly', [UserController::class, 'updateMobileDirectly'])->name('update-mobile-directly');
    Route::put('update-password-directly', [UserController::class, 'updatePasswordDirectly'])->name('update-password-directly');
    Route::put('update-email-directly', [UserController::class, 'updateEmailDirectly'])->name('update-email-directly');
    Route::get('import', [UserController::class, 'importFrom'])->name('import');
    Route::post('import', [UserController::class, 'import']);
});

Route::prefix('core/user/resume')->name('core.user.resume.')->group(function (){
    Route::get('{user:id}', [ResumeController::class, 'form'])->name('form');
    Route::post('{user:id}', [ResumeController::class, 'save'])->name('save');
});

/*Route::name('auth.')->group(function () {
    Route::view('login', 'pages.auth.index')
        ->name('login.form')->middleware('guest');

    Route::get('verify', [AuthenticationController::class, 'verifyForm'])
        ->name('verify.form')->middleware('auth');

    Route::view('password-reset', 'pages.auth.reset')
        ->middleware('guest')->name('reset.password');

    Route::get('password-reset-form', [AuthenticationController::class, 'passwordResetForm'])
        ->middleware('auth')->name('reset.form');
});

Route::prefix('core/auth')->name('auth.')
    ->group(function () {
        Route::post('login', [AuthenticationController::class, 'login'])
            ->name('login')->middleware('guest');

        Route::post('register', [AuthenticationController::class, 'register'])
            ->name('register')->middleware('guest');

        Route::post('verify/otp', [AuthenticationController::class, 'verifyOTP'])
            ->name('verify.otp');

        Route::post('mobile/update', [AuthenticationController::class, 'mobileUpdate'])
            ->name('mobile.update')->middleware('auth');

        Route::post('email/update', [AuthenticationController::class, 'emailUpdate'])
            ->name('email.update')->middleware('auth');

        Route::post('send/otp', [AuthenticationController::class, 'sendOTP'])
            ->name('send.otp');

        Route::get('logout', [AuthenticationController::class, 'logout'])
            ->name('logout')->middleware('auth');

        Route::post('do-reset-password', [AuthenticationController::class, 'doReset'])
            ->middleware('auth')->name('do-reset');

        Route::get('redirect', [AuthenticationController::class, 'redirect'])
            ->name('redirect')->middleware('guest');

        Route::get('google-callback', [AuthenticationController::class, 'googleCallback'])
            ->name('google-redirect')->middleware('guest');

        Route::get('github-callback', [AuthenticationController::class, 'githubCallback'])
            ->name('github-redirect')->middleware('guest');

        Route::get('linkedin-callback', [AuthenticationController::class, 'linkedinCallback'])
            ->name('linkedin-redirect')->middleware('guest');
    });*/
