<?php

// Teacher && Mentor routes.
use Illuminate\Support\Facades\Route;
use App\Core\Mentor\Http\Controllers\MentorshipController;
use App\Core\Mentor\Http\Controllers\TeacherController;

Route::prefix('app')->group(function () {

    Route::prefix('mentors')->group(function () {
        Route::get('', [MentorshipController::class,'index']);
        Route::post('', [MentorshipController::class,'assign']);

        Route::post('{id}/changeLevel', [MentorshipController::class,'changeLevel']);
        Route::post('{id}/setAssistant', [MentorshipController::class,'setAssistant']);
        Route::post('{id}/delete', [MentorshipController::class,'delete']);
        Route::post('{id}/update-user-login', [MentorshipController::class,'updateUserLogin']);
    });

    Route::get('teachers', [TeacherController::class,'index']);
    Route::post('teacher/{id}/update-info', [TeacherController::class,'updateInfo']);
});
