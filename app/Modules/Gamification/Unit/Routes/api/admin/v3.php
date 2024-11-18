<?php

use App\Modules\Gamification\Unit\Http\Controllers\API\V3\Admin\UnitAssignmentConditionController;
use App\Modules\Gamification\Unit\Http\Controllers\API\V3\Admin\UserUnitController;
use App\Modules\Gamification\Unit\Http\Controllers\API\V3\Admin\UnitController;
use Illuminate\Support\Facades\Route;

Route::prefix('unit-assignment-condition')->name('unit-assignment-condition.')->middleware('auth:api')->group(function () {
    Route::get('/', [UnitAssignmentConditionController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [UnitAssignmentConditionController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [UnitAssignmentConditionController::class, 'show'])->name('show');
    Route::patch('/{id}', [UnitAssignmentConditionController::class, 'signal'])->name('signal');
    Route::post('/', [UnitAssignmentConditionController::class, 'store'])->name('store');
    Route::put('/{id}', [UnitAssignmentConditionController::class, 'update'])->name('update');
    Route::delete('/{id}', [UnitAssignmentConditionController::class, 'delete'])->name('delete');
});
Route::prefix('user-unit')->name('user-unit.')->middleware('auth:api')->group(function () {
    Route::get('/', [UserUnitController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [UserUnitController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [UserUnitController::class, 'show'])->name('show');
    Route::patch('/{id}', [UserUnitController::class, 'signal'])->name('signal');
    Route::post('/', [UserUnitController::class, 'store'])->name('store');
    Route::put('/{id}', [UserUnitController::class, 'update'])->name('update');
    Route::delete('/{id}', [UserUnitController::class, 'delete'])->name('delete');
});
Route::prefix('unit')->name('unit.')->middleware('auth:api')->group(function () {
    Route::get('/', [UnitController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [UnitController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [UnitController::class, 'show'])->name('show');
    Route::patch('/{id}', [UnitController::class, 'signal'])->name('signal');
    Route::post('/', [UnitController::class, 'store'])->name('store');
    Route::put('/{id}', [UnitController::class, 'update'])->name('update');
    Route::delete('/{id}', [UnitController::class, 'delete'])->name('delete');
});