<?php

use App\Core\User\Http\Controllers\API\V3\Admin\UserController;
use App\Core\User\Http\Controllers\API\V3\Admin\UserSettingController;
use App\Core\User\Http\Controllers\API\V3\Admin\UserRequestController;
use App\Core\User\Http\Controllers\API\V3\Admin\ResumeController;
use Illuminate\Support\Facades\Route;

Route::prefix('user')->name('user.')->middleware('auth:api')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::get('/{id}', [UserController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [UserController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [UserController::class, 'signal'])->name('signal');
    Route::post('/', [UserController::class, 'store'])->name('store');
    Route::put('/{id}', [UserController::class, 'update'])->name('update');
    Route::delete('/{id}', [UserController::class, 'delete'])->name('delete');
});
Route::prefix('user-setting')->name('user-setting.')->middleware('auth:api')->group(function () {
    Route::get('/', [UserSettingController::class, 'index'])->name('index');
    Route::get('/{id}', [UserSettingController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [UserSettingController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [UserSettingController::class, 'signal'])->name('signal');
    Route::post('/', [UserSettingController::class, 'store'])->name('store');
    Route::put('/{id}', [UserSettingController::class, 'update'])->name('update');
    Route::delete('/{id}', [UserSettingController::class, 'delete'])->name('delete');
});
Route::prefix('user-request')->name('user-request.')->middleware('auth:api')->group(function () {
    Route::get('/', [UserRequestController::class, 'index'])->name('index');
    Route::get('/{id}', [UserRequestController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [UserRequestController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [UserRequestController::class, 'signal'])->name('signal');
    Route::post('/', [UserRequestController::class, 'store'])->name('store');
    Route::put('/{id}', [UserRequestController::class, 'update'])->name('update');
    Route::delete('/{id}', [UserRequestController::class, 'delete'])->name('delete');
});
Route::prefix('resume')->name('resume.')->middleware('auth:api')->group(function () {
    Route::get('/', [ResumeController::class, 'index'])->name('index');
    Route::get('/{id}', [ResumeController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [ResumeController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [ResumeController::class, 'signal'])->name('signal');
    Route::post('/', [ResumeController::class, 'store'])->name('store');
    Route::put('/{id}', [ResumeController::class, 'update'])->name('update');
    Route::delete('/{id}', [ResumeController::class, 'delete'])->name('delete');
});