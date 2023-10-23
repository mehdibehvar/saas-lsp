<?php

use App\Core\Notification\Http\Controllers\API\V1\NotificationController;
use Illuminate\Support\Facades\Route;

Route::prefix('notifications')
    ->name('notifications.')
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::patch('/read-all', [NotificationController::class, 'readAll'])->name('read-all');
    });