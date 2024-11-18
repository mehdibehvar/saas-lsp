<?php

use App\Modules\LMS\Faculty\Http\Controllers\API\V3\Admin\ProductFacultyController;
use Illuminate\Support\Facades\Route;

Route::prefix('product-faculty')->name('product-faculty.')->middleware('auth:api')->group(function () {
    Route::get('/', [ProductFacultyController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [ProductFacultyController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [ProductFacultyController::class, 'show'])->name('show');
    Route::patch('/{id}', [ProductFacultyController::class, 'signal'])->name('signal');
    Route::post('/', [ProductFacultyController::class, 'store'])->name('store');
    Route::put('/{id}', [ProductFacultyController::class, 'update'])->name('update');
    Route::delete('/{id}', [ProductFacultyController::class, 'delete'])->name('delete');
});