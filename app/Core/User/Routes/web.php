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

use App\Core\User\Entities\User;
use App\Core\User\Http\Controllers\ResumeController;
use App\Core\User\Http\Controllers\UserAddressController;
use App\Core\User\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('me')->name('me.')->group(static function (): void {
    Route::get('profile', [UserController::class, 'me'])->name('profile');
});

Route::prefix('core/user')->name('core.user.')->group(static function (): void {
    Route::get('list', [UserController::class, 'list'])
        ->can('viewAny', User::class)
        ->name('list')
    ;

    Route::get('get-for-select', [UserController::class, 'getForSelect'])
        ->can('getForSelect', User::class)
        ->name('getForSelect')
    ;

    Route::post('create', [UserController::class, 'create'])
        ->can('create', User::class)
        ->name('create')
    ;

    Route::get('login-as={user:id}', [UserController::class, 'loginAsAnotherUser'])
        ->middleware('login-as.is-not.platform-owner')
        ->name('login-as')
    ;

    Route::get('login-as-yourself', [UserController::class, 'loginAsYourself'])
        ->name('login-as-yourself')
    ;

    Route::put('update-password', [UserController::class, 'updatePassword'])
        ->name('update-password')
    ;

    Route::put('update-info', [UserController::class, 'updateInfo'])
        ->name('update-info')
    ;

    Route::put('update-mobile', [UserController::class, 'updateMobile'])
        ->name('update-mobile')
    ;

    Route::put('update-mobile-directly', [UserController::class, 'updateMobileDirectly'])
        ->name('update-mobile-directly')
    ;

    Route::put('update-password-directly', [UserController::class, 'updatePasswordDirectly'])
        ->name('update-password-directly')
    ;

    Route::put('update-email-directly', [UserController::class, 'updateEmailDirectly'])
        ->name('update-email-directly')
    ;

    Route::put('update-name-directly', [UserController::class, 'updateNameDirectly'])
        ->name('update-name-directly')
    ;

    Route::put('update-verification-info', [UserController::class, 'updateVerificationInfo'])
        ->name('update-verification-info')
    ;

    Route::put('update-address', [UserAddressController::class, 'update'])
        ->name('update-address')
    ;

    Route::get('import', [UserController::class, 'importFrom'])
        ->name('import')
    ;

    Route::post('import', [UserController::class, 'import']);
});

Route::prefix('core/user/resume')->name('core.user.resume.')->group(static function (): void {
    Route::get('{user:id}', [ResumeController::class, 'form'])->name('form');
    Route::post('{user:id}', [ResumeController::class, 'save'])->name('save');
});
