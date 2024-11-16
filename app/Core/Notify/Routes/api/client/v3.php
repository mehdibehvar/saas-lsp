<?php

use App\Core\Notify\Http\Controllers\API\V3\Client\NotificationController;
use App\Core\Notify\Http\Controllers\API\V3\Client\NotificationMessageController;
use App\Core\Notify\Http\Controllers\API\V3\Client\NotificationTemplateController;
use App\Core\Notify\Http\Controllers\API\V3\Client\NotificationUserController;
use App\Core\Notify\Http\Controllers\API\V3\Client\UserTelegramController;
use Illuminate\Support\Facades\Route;

Route::prefix('notification-user')->name('notification-user.')->group(function () {
    Route::get('/', [NotificationUserController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [NotificationUserController::class, 'show'])->name('show');
    Route::patch('/{id}', [NotificationUserController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('user-telegram')->name('user-telegram.')->group(function () {
    Route::get('/', [UserTelegramController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [UserTelegramController::class, 'show'])->name('show');
    Route::patch('/{id}', [UserTelegramController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('notification')->name('notification.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [NotificationController::class, 'show'])->name('show');
    Route::patch('/{id}', [NotificationController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('notification-template')->name('notification-template.')->group(function () {
    Route::get('/', [NotificationTemplateController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [NotificationTemplateController::class, 'show'])->name('show');
    Route::patch('/{id}', [NotificationTemplateController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('notification-message')->name('notification-message.')->group(function () {
    Route::get('/', [NotificationMessageController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [NotificationMessageController::class, 'show'])->name('show');
    Route::patch('/{id}', [NotificationMessageController::class, 'signal'])->name('signal')->middleware('auth:api');
});
