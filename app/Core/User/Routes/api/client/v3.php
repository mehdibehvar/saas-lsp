<?php

use App\Core\User\Http\Controllers\API\V3\Client\UserController;
use App\Core\User\Http\Controllers\API\V3\Client\UserSettingController;
use App\Core\User\Http\Controllers\API\V3\Client\UserRequestController;
use App\Core\User\Http\Controllers\API\V3\Client\ResumeController;
use Illuminate\Support\Facades\Route;

Route::prefix('user')->name('user.')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::get('/{id}', [UserController::class, 'show'])->name('show');
    Route::patch('/{id}', [UserController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('user-setting')->name('user-setting.')->group(function () {
    Route::get('/', [UserSettingController::class, 'index'])->name('index');
    Route::get('/{id}', [UserSettingController::class, 'show'])->name('show');
    Route::patch('/{id}', [UserSettingController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('user-request')->name('user-request.')->group(function () {
    Route::get('/', [UserRequestController::class, 'index'])->name('index');
    Route::get('/{id}', [UserRequestController::class, 'show'])->name('show');
    Route::patch('/{id}', [UserRequestController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('resume')->name('resume.')->group(function () {
    Route::get('/', [ResumeController::class, 'index'])->name('index');
    Route::get('/{id}', [ResumeController::class, 'show'])->name('show');
    Route::patch('/{id}', [ResumeController::class, 'signal'])->name('signal')->middleware('auth:api');
});