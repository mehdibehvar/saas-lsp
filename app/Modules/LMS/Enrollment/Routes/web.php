<?php

use App\Modules\LMS\Enrollment\Http\Controllers\EnrollmentController;
use Illuminate\Support\Facades\Route;

Route::prefix('lms/enrollment')->group(function () {
    Route::get('list', [EnrollmentController::class, 'index'])->name('lms.enrollment.list');
});
