<?php

use App\Modules\LMS\Enrollment\Http\Controllers\API\V3\Admin\EnrollmentController;
use Illuminate\Support\Facades\Route;

Route::prefix('enrollment')->name('enrollment.')->middleware('auth:api')->group(function () {
    Route::get('/', [EnrollmentController::class, 'index'])->name('index');
//    Route::get('/key-val-list/{field}', [EnrollmentController::class, 'keyValList'])->name('keyValList');
//    Route::get('/{id}/{field?}', [EnrollmentController::class, 'show'])->name('show');
//    Route::patch('/{id}', [EnrollmentController::class, 'signal'])->name('signal');
//    Route::post('/', [EnrollmentController::class, 'store'])->name('store');
//    Route::put('/{id}', [EnrollmentController::class, 'update'])->name('update');
//    Route::delete('/{id}', [EnrollmentController::class, 'delete'])->name('delete');
});