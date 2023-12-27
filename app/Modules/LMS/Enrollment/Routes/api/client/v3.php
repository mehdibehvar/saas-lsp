<?php

use App\Modules\LMS\Enrollment\Http\Controllers\API\V3\Client\CertificationController;
use App\Modules\LMS\Enrollment\Http\Controllers\API\V3\Client\ChapterEnrollmentController;
use App\Modules\LMS\Enrollment\Http\Controllers\API\V3\Client\EnrollmentLogController;
use App\Modules\LMS\Enrollment\Http\Controllers\API\V3\Client\EnrollmentController;
use Illuminate\Support\Facades\Route;

Route::prefix('certification')->name('certification.')->group(function () {
    Route::get('/', [CertificationController::class, 'index'])->name('index');
    Route::get('/{id}', [CertificationController::class, 'show'])->name('show');
    Route::patch('/{id}', [CertificationController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('chapter-enrollment')->name('chapter-enrollment.')->group(function () {
    Route::get('/', [ChapterEnrollmentController::class, 'index'])->name('index');
    Route::get('/{id}', [ChapterEnrollmentController::class, 'show'])->name('show');
    Route::patch('/{id}', [ChapterEnrollmentController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('enrollment-log')->name('enrollment-log.')->group(function () {
    Route::get('/', [EnrollmentLogController::class, 'index'])->name('index');
    Route::get('/{id}', [EnrollmentLogController::class, 'show'])->name('show');
    Route::patch('/{id}', [EnrollmentLogController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('enrollment')->name('enrollment.')->group(function () {
    Route::get('/', [EnrollmentController::class, 'index'])->name('index');
    Route::get('/{id}', [EnrollmentController::class, 'show'])->name('show');
    Route::patch('/{id}', [EnrollmentController::class, 'signal'])->name('signal')->middleware('auth:api');
});