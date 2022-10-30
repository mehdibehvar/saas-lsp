<?php

use Illuminate\Support\Facades\Route;
use Modules\User\Http\Controllers\API\V1\UsersController;

Route::prefix('users')->group(function () {
    Route::post('verify/mobile', [UsersController::class, 'verify_mobile']);
    Route::post('change/password', [UsersController::class, 'changePassword']);
    Route::post('change/email', [UsersController::class, 'changeEmail']);
    Route::post('set-roles', [UsersController::class, 'set_roles']);
});
