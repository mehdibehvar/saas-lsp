<?php

use App\Modules\HR\Shared\Http\Controllers\API\V3\Client\PositionController;
use App\Modules\HR\Shared\Http\Controllers\API\V3\Client\EmployeeController;
use App\Modules\HR\Shared\Http\Controllers\API\V3\Client\TeamController;
use Illuminate\Support\Facades\Route;

Route::prefix('position')->name('position.')->group(function () {
    Route::get('/', [PositionController::class, 'index'])->name('index');
    Route::get('/{id}', [PositionController::class, 'show'])->name('show');
    Route::patch('/{id}', [PositionController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('employee')->name('employee.')->group(function () {
    Route::get('/', [EmployeeController::class, 'index'])->name('index');
    Route::get('/{id}', [EmployeeController::class, 'show'])->name('show');
    Route::patch('/{id}', [EmployeeController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('team')->name('team.')->group(function () {
    Route::get('/', [TeamController::class, 'index'])->name('index');
    Route::get('/{id}', [TeamController::class, 'show'])->name('show');
    Route::patch('/{id}', [TeamController::class, 'signal'])->name('signal')->middleware('auth:api');
});