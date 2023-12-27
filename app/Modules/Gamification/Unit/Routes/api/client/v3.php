<?php

use App\Modules\Gamification\Unit\Http\Controllers\API\V3\Client\UnitAssignmentConditionController;
use App\Modules\Gamification\Unit\Http\Controllers\API\V3\Client\UserUnitController;
use App\Modules\Gamification\Unit\Http\Controllers\API\V3\Client\UnitController;
use Illuminate\Support\Facades\Route;

Route::prefix('unit-assignment-condition')->name('unit-assignment-condition.')->group(function () {
    Route::get('/', [UnitAssignmentConditionController::class, 'index'])->name('index');
    Route::get('/{id}', [UnitAssignmentConditionController::class, 'show'])->name('show');
    Route::patch('/{id}', [UnitAssignmentConditionController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('user-unit')->name('user-unit.')->group(function () {
    Route::get('/', [UserUnitController::class, 'index'])->name('index');
    Route::get('/{id}', [UserUnitController::class, 'show'])->name('show');
    Route::patch('/{id}', [UserUnitController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('unit')->name('unit.')->group(function () {
    Route::get('/', [UnitController::class, 'index'])->name('index');
    Route::get('/{id}', [UnitController::class, 'show'])->name('show');
    Route::patch('/{id}', [UnitController::class, 'signal'])->name('signal')->middleware('auth:api');
});