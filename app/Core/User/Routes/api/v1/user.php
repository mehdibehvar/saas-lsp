<?php

use App\Core\User\Http\Controllers\API\V1\UserRequestsController;
use App\Core\User\Http\Controllers\API\V1\UsersController;
use Illuminate\Support\Facades\Route;

Route::prefix('users')->group(function () {
    Route::post('verify/mobile', [UsersController::class, 'verifyMobile']);
    Route::post('change/password', [UsersController::class, 'changePassword']);
    Route::post('change/email', [UsersController::class, 'changeEmail']);
    Route::post('set-roles', [UsersController::class, 'setRoles']);
});

Route::prefix('app')->group(function () {
    Route::post('request/add-and-verify', [UserRequestsController::class, 'addAndVerify']);
    Route::get('create-new-user', [UsersController::class, 'create']);
});

Route::prefix('users')->group(function () {
    Route::get('', [\App\Core\User\Http\Controllers\API\V1\UserController::class, 'list']);
    Route::get('{id}', [\App\Core\User\Http\Controllers\API\V1\UserController::class, 'find']);
});
