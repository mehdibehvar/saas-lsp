<?php

use App\Core\Notify\Http\Controllers\API\V3\Admin\NotificationUserController;
use App\Core\Notify\Http\Controllers\API\V3\Admin\UserTelegramController;
use App\Core\Notify\Http\Controllers\API\V3\Admin\NotificationController;
use App\Core\Notify\Http\Controllers\API\V3\Admin\LaravelNotificationController;
use App\Core\Notify\Http\Controllers\API\V3\Admin\NotificationTemplateController;
use App\Core\Notify\Http\Controllers\API\V3\Admin\NotificationMessageController;
use Illuminate\Support\Facades\Route;

Route::prefix('notification-user')->name('notification-user.')->middleware('auth:api')->group(function () {
    Route::get('/', [NotificationUserController::class, 'index'])->name('index');
    Route::get('/{id}', [NotificationUserController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [NotificationUserController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [NotificationUserController::class, 'signal'])->name('signal');
    Route::post('/', [NotificationUserController::class, 'store'])->name('store');
    Route::put('/{id}', [NotificationUserController::class, 'update'])->name('update');
    Route::delete('/{id}', [NotificationUserController::class, 'delete'])->name('delete');
});
Route::prefix('user-telegram')->name('user-telegram.')->middleware('auth:api')->group(function () {
    Route::get('/', [UserTelegramController::class, 'index'])->name('index');
    Route::get('/{id}', [UserTelegramController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [UserTelegramController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [UserTelegramController::class, 'signal'])->name('signal');
    Route::post('/', [UserTelegramController::class, 'store'])->name('store');
    Route::put('/{id}', [UserTelegramController::class, 'update'])->name('update');
    Route::delete('/{id}', [UserTelegramController::class, 'delete'])->name('delete');
});
Route::prefix('notification')->name('notification.')->middleware('auth:api')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::get('/{id}', [NotificationController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [NotificationController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [NotificationController::class, 'signal'])->name('signal');
    Route::post('/', [NotificationController::class, 'store'])->name('store');
    Route::put('/{id}', [NotificationController::class, 'update'])->name('update');
    Route::delete('/{id}', [NotificationController::class, 'delete'])->name('delete');
});
Route::prefix('laravel-notification')->name('laravel-notification.')->middleware('auth:api')->group(function () {
    Route::get('/', [LaravelNotificationController::class, 'index'])->name('index');
    Route::get('/{id}', [LaravelNotificationController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [LaravelNotificationController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [LaravelNotificationController::class, 'signal'])->name('signal');
    Route::post('/', [LaravelNotificationController::class, 'store'])->name('store');
    Route::put('/{id}', [LaravelNotificationController::class, 'update'])->name('update');
    Route::delete('/{id}', [LaravelNotificationController::class, 'delete'])->name('delete');
});
Route::prefix('notification-template')->name('notification-template.')->middleware('auth:api')->group(function () {
    Route::get('/', [NotificationTemplateController::class, 'index'])->name('index');
    Route::get('/{id}', [NotificationTemplateController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [NotificationTemplateController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [NotificationTemplateController::class, 'signal'])->name('signal');
    Route::post('/', [NotificationTemplateController::class, 'store'])->name('store');
    Route::put('/{id}', [NotificationTemplateController::class, 'update'])->name('update');
    Route::delete('/{id}', [NotificationTemplateController::class, 'delete'])->name('delete');
});
Route::prefix('notification-message')->name('notification-message.')->middleware('auth:api')->group(function () {
    Route::get('/', [NotificationMessageController::class, 'index'])->name('index');
    Route::get('/{id}', [NotificationMessageController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [NotificationMessageController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [NotificationMessageController::class, 'signal'])->name('signal');
    Route::post('/', [NotificationMessageController::class, 'store'])->name('store');
    Route::put('/{id}', [NotificationMessageController::class, 'update'])->name('update');
    Route::delete('/{id}', [NotificationMessageController::class, 'delete'])->name('delete');
});