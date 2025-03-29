<?php

use App\Core\Platform\Http\Controllers\API\V3\Admin\ClientSettingController;
use App\Core\Platform\Http\Controllers\API\V3\Admin\SettingController;
use App\Core\Platform\Http\Controllers\API\V3\Admin\ThemeController;
use App\Core\Platform\Http\Controllers\API\V3\Admin\PlatformController;
use Illuminate\Support\Facades\Route;

Route::prefix('setting')->name('setting.')->middleware('auth:api')->group(function () {
    Route::get('/', [SettingController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [SettingController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [SettingController::class, 'show'])->name('show');
    Route::patch('/{id}', [SettingController::class, 'signal'])->name('signal');
    Route::post('/', [SettingController::class, 'store'])->name('store');
    Route::put('/{id}', [SettingController::class, 'update'])->name('update');
    Route::delete('/{id}', [SettingController::class, 'delete'])->name('delete');
});
Route::prefix('client-setting')->name('client-setting.')->middleware('auth:api')->group(function () {
    Route::get('/', [ClientSettingController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [ClientSettingController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [ClientSettingController::class, 'show'])->name('show');
    Route::patch('/{id}', [ClientSettingController::class, 'signal'])->name('signal');
    Route::post('/', [ClientSettingController::class, 'store'])->name('store');
    Route::put('/{id}', [ClientSettingController::class, 'update'])->name('update');
    Route::delete('/{id}', [ClientSettingController::class, 'delete'])->name('delete');
});
Route::prefix('theme')->name('theme.')->middleware('auth:api')->group(function () {
    Route::get('/', [ThemeController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [ThemeController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [ThemeController::class, 'show'])->name('show');
    Route::patch('/{id}', [ThemeController::class, 'signal'])->name('signal');
    Route::post('/', [ThemeController::class, 'store'])->name('store');
    Route::put('/{id}', [ThemeController::class, 'update'])->name('update');
    Route::delete('/{id}', [ThemeController::class, 'delete'])->name('delete');
});
Route::prefix('platform')->name('platform.')->middleware('auth:api')->group(function () {
    Route::get('/', [PlatformController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [PlatformController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [PlatformController::class, 'show'])->name('show');
    Route::patch('/{id}', [PlatformController::class, 'signal'])->name('signal');
    Route::post('/', [PlatformController::class, 'store'])->name('store');
    Route::put('/{id}', [PlatformController::class, 'update'])->name('update');
    Route::delete('/{id}', [PlatformController::class, 'delete'])->name('delete');
});