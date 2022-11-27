<?php

// Teacher && Mentor routes.
use Illuminate\Support\Facades\Route;
use Core\Mentor\Http\Controllers\MentorshipController;
use Core\Mentor\Http\Controllers\TeachersController;

Route::prefix('app')->group(function () {

    Route::prefix('mentors')->group(function () {
        Route::get('', [MentorshipController::class,'index']);
        Route::post('', [MentorshipController::class,'assign']);

        Route::post('{id}/changeLevel', [MentorshipController::class,'changeLevel']);
        Route::post('{id}/setAssistant', [MentorshipController::class,'setAssistant']);
        Route::post('{id}/delete', [MentorshipController::class,'delete']);
        Route::post('{id}/update-user-login', [MentorshipController::class,'updateUserLogin']);
    });

    Route::get('teachers', [TeachersController::class,'index']);
    Route::post('teacher/{id}/update-info', [TeachersController::class,'updateInfo']);
});
