<?php

use App\Modules\LMS\Enrollment\Http\Controllers\API\V3\Admin\ChapterEnrollmentController;
use App\Modules\LMS\Enrollment\Http\Controllers\API\V3\Admin\EnrollmentController;
use App\Modules\LMS\Enrollment\Http\Controllers\API\V3\Admin\EnrollmentLogController;
use Illuminate\Support\Facades\Route;

Route::prefix('chapter-enrollment')->name('chapter-enrollment.')->middleware('auth:api')->group(function () {
    Route::get('/', [ChapterEnrollmentController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [ChapterEnrollmentController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [ChapterEnrollmentController::class, 'show'])->name('show');
    Route::patch('/{id}', [ChapterEnrollmentController::class, 'signal'])->name('signal');
    Route::post('/', [ChapterEnrollmentController::class, 'store'])->name('store');
    Route::put('/{id}', [ChapterEnrollmentController::class, 'update'])->name('update');
    Route::delete('/{id}', [ChapterEnrollmentController::class, 'delete'])->name('delete');
});
Route::prefix('enrollment-log')->name('enrollment-log.')->middleware('auth:api')->group(function () {
    Route::get('/', [EnrollmentLogController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [EnrollmentLogController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [EnrollmentLogController::class, 'show'])->name('show');
    Route::patch('/{id}', [EnrollmentLogController::class, 'signal'])->name('signal');
    Route::post('/', [EnrollmentLogController::class, 'store'])->name('store');
    Route::put('/{id}', [EnrollmentLogController::class, 'update'])->name('update');
    Route::delete('/{id}', [EnrollmentLogController::class, 'delete'])->name('delete');
});
Route::prefix('enrollment')->name('enrollment.')->middleware('auth:api')->group(function () {
    Route::get('/', [EnrollmentController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [EnrollmentController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [EnrollmentController::class, 'show'])->name('show');
    Route::patch('/{id}', [EnrollmentController::class, 'signal'])->name('signal');
    Route::post('/', [EnrollmentController::class, 'store'])->name('store');
    Route::put('/{id}', [EnrollmentController::class, 'update'])->name('update');
    Route::delete('/{id}', [EnrollmentController::class, 'delete'])->name('delete');
});