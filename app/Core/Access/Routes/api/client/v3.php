<?php

use App\Core\Access\Http\Controllers\API\V3\Client\RoleController;
use App\Core\Access\Http\Controllers\API\V3\Client\PermissionController;
use Illuminate\Support\Facades\Route;

Route::prefix('role')->name('role.')->group(function () {
    Route::get('/', [RoleController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [RoleController::class, 'show'])->name('show');
    Route::patch('/{id}', [RoleController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('permission')->name('permission.')->group(function () {
    Route::get('/', [PermissionController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [PermissionController::class, 'show'])->name('show');
    Route::patch('/{id}', [PermissionController::class, 'signal'])->name('signal')->middleware('auth:api');
});