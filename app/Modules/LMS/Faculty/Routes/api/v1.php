<?php

use Illuminate\Support\Facades\Route;
use App\Modules\LMS\Faculty\Http\Controllers\API\TeacherController;
use App\Modules\LMS\Faculty\Http\Controllers\API\MentorController;

Route::prefix('v1/lms/faculty/teachers')->group(function () {
    Route::get('stats', [TeacherController::class, 'stats']);
});

Route::prefix('v1/lms/faculty/mentors')->group(function () {
    Route::get('stats', [MentorController::class, 'stats']);
});

