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

//use App\Core\User\Http\Controllers\API\V3\Admin\ResumeController;
use App\Core\User\Http\Controllers\API\V3\Admin\JobController;
use App\Core\User\Http\Controllers\API\V3\Admin\UserController;
//use App\Core\User\Http\Controllers\API\V3\Admin\UserRequestController;
//use App\Core\User\Http\Controllers\API\V3\Admin\UserSettingController;
use Illuminate\Support\Facades\Route;

Route::prefix('user')
    ->name('user.')
    ->middleware(['auth:api'])
    ->group(static function (): void {
        Route::get('/', [UserController::class, 'index'])->name('index');
//        Route::get('/key-val-list/{field}', [UserController::class, 'keyValList'])->name('keyValList');
//        Route::get('/{id}/{field?}', [UserController::class, 'show'])->name('show');
//        Route::patch('/{id}', [UserController::class, 'signal'])->name('signal');
//        Route::post('/', [UserController::class, 'store'])->name('store');
//        Route::put('/{id}', [UserController::class, 'update'])->name('update');
//        Route::delete('/{id}', [UserController::class, 'delete'])->name('delete');
        Route::post('store-tags/{mobile}', [UserController::class, 'storeTags'])->name('storeTags');
    });

Route::prefix('job')
    ->name('job.')
    ->middleware(['auth:api'])
    ->group(static function (): void {
        Route::get('key-val-list/{field}', [JobController::class, 'keyValList'])->name('keyValList');
    });

//Route::prefix('user-setting')
//    ->name('user-setting.')
//    ->middleware(['auth:api', 'throttle:20'])
//    ->group(static function (): void {
//        Route::get('/', [UserSettingController::class, 'index'])->name('index');
//        Route::get('/key-val-list/{field}', [UserSettingController::class, 'keyValList'])->name('keyValList');
//        Route::get('/{id}/{field?}', [UserSettingController::class, 'show'])->name('show');
//        Route::patch('/{id}', [UserSettingController::class, 'signal'])->name('signal');
//        Route::post('/', [UserSettingController::class, 'store'])->name('store');
//        Route::put('/{id}', [UserSettingController::class, 'update'])->name('update');
//        Route::delete('/{id}', [UserSettingController::class, 'delete'])->name('delete');
//    });
//
//Route::prefix('user-request')
//    ->name('user-request.')
//    ->middleware(['auth:api', 'throttle:20'])
//    ->group(static function (): void {
//        Route::get('/', [UserRequestController::class, 'index'])->name('index');
//        Route::get('/key-val-list/{field}', [UserRequestController::class, 'keyValList'])->name('keyValList');
//        Route::get('/{id}/{field?}', [UserRequestController::class, 'show'])->name('show');
//        Route::patch('/{id}', [UserRequestController::class, 'signal'])->name('signal');
//        Route::post('/', [UserRequestController::class, 'store'])->name('store');
//        Route::put('/{id}', [UserRequestController::class, 'update'])->name('update');
//        Route::delete('/{id}', [UserRequestController::class, 'delete'])->name('delete');
//    });
//
//Route::prefix('resume')
//    ->name('resume.')
//    ->middleware(['auth:api', 'throttle:20'])
//    ->group(static function (): void {
//        Route::get('/', [ResumeController::class, 'index'])->name('index');
//        Route::get('/key-val-list/{field}', [ResumeController::class, 'keyValList'])->name('keyValList');
//        Route::get('/{id}/{field?}', [ResumeController::class, 'show'])->name('show');
//        Route::patch('/{id}', [ResumeController::class, 'signal'])->name('signal');
//        Route::post('/', [ResumeController::class, 'store'])->name('store');
//        Route::put('/{id}', [ResumeController::class, 'update'])->name('update');
//        Route::delete('/{id}', [ResumeController::class, 'delete'])->name('delete');
//    });
