<?php

use Illuminate\Support\Facades\Route;
use App\Core\Notify\Http\Controllers\API\V1\Admin\AdminNotificationController;

Route::apiResource('notifications', AdminNotificationController::class)->except(['update']);
