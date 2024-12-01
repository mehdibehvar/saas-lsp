<?php

use App\Modules\HR\Shared\Http\Controllers\API\V3\Admin\PositionController;
use App\Modules\HR\Shared\Http\Controllers\API\V3\Admin\EmployeeController;
use App\Modules\HR\Shared\Http\Controllers\API\V3\Admin\TeamController;
use Illuminate\Support\Facades\Route;

Route::prefix('position')->name('position.')->middleware('auth:api')->group(function () {
    Route::get('/', [PositionController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [PositionController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [PositionController::class, 'show'])->name('show');
    Route::patch('/{id}', [PositionController::class, 'signal'])->name('signal');
    Route::post('/', [PositionController::class, 'store'])->name('store');
    Route::put('/{id}', [PositionController::class, 'update'])->name('update');
    Route::delete('/{id}', [PositionController::class, 'delete'])->name('delete');
});
Route::prefix('employee')->name('employee.')->middleware('auth:api')->group(function () {
    Route::get('/', [EmployeeController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [EmployeeController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [EmployeeController::class, 'show'])->name('show');
    Route::patch('/{id}', [EmployeeController::class, 'signal'])->name('signal');
    Route::post('/', [EmployeeController::class, 'store'])->name('store');
    Route::put('/{id}', [EmployeeController::class, 'update'])->name('update');
    Route::delete('/{id}', [EmployeeController::class, 'delete'])->name('delete');
});
Route::prefix('team')->name('team.')->middleware('auth:api')->group(function () {
    Route::get('/', [TeamController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [TeamController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [TeamController::class, 'show'])->name('show');
    Route::patch('/{id}', [TeamController::class, 'signal'])->name('signal');
    Route::post('/', [TeamController::class, 'store'])->name('store');
    Route::put('/{id}', [TeamController::class, 'update'])->name('update');
    Route::delete('/{id}', [TeamController::class, 'delete'])->name('delete');
});