<?php

use App\Core\Access\Http\Controllers\API\V3\Admin\RoleController;
use App\Core\Access\Http\Controllers\API\V3\Admin\PermissionController;
use Illuminate\Support\Facades\Route;

Route::prefix('role')->name('role.')->middleware('auth:api')->group(function () {
    Route::get('/', [RoleController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [RoleController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [RoleController::class, 'show'])->name('show');
    Route::patch('/{id}', [RoleController::class, 'signal'])->name('signal');
    Route::post('/', [RoleController::class, 'store'])->name('store');
    Route::put('/{id}', [RoleController::class, 'update'])->name('update');
    Route::delete('/{id}', [RoleController::class, 'delete'])->name('delete');
});
Route::prefix('permission')->name('permission.')->middleware('auth:api')->group(function () {
    Route::get('/', [PermissionController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [PermissionController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [PermissionController::class, 'show'])->name('show');
    Route::patch('/{id}', [PermissionController::class, 'signal'])->name('signal');
    Route::post('/', [PermissionController::class, 'store'])->name('store');
    Route::put('/{id}', [PermissionController::class, 'update'])->name('update');
    Route::delete('/{id}', [PermissionController::class, 'delete'])->name('delete');
});