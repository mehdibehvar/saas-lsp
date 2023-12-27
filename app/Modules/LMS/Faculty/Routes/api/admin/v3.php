<?php

use App\Modules\LMS\Faculty\Http\Controllers\API\V3\Admin\FacultyController;
use Illuminate\Support\Facades\Route;

Route::prefix('faculty')->name('faculty.')->middleware('auth:api')->group(function () {
    Route::get('/', [FacultyController::class, 'index'])->name('index');
    Route::get('/{id}', [FacultyController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [FacultyController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [FacultyController::class, 'signal'])->name('signal');
    Route::post('/', [FacultyController::class, 'store'])->name('store');
    Route::put('/{id}', [FacultyController::class, 'update'])->name('update');
    Route::delete('/{id}', [FacultyController::class, 'delete'])->name('delete');
});