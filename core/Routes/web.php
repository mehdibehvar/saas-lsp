<?php

// Teacher && Mentor routes.
use Illuminate\Support\Facades\Route;
use Core\Mentor\Http\Controllers\MentorshipController;
use Core\Mentor\Http\Controllers\TeachersController;

Route::prefix('app')->group(function () {

    Route::prefix('mentors')->group(function () {
        Router::get('', [MentorshipController::class,'index']);
        Router::post('', [MentorshipController::class,'assign']);

        Router::post('{id}/changeLevel', [MentorshipController::class,'changeLevel']);
        Router::post('{id}/setAssistant', [MentorshipController::class,'setAssistant']);
        Router::post('{id}/delete', [MentorshipController::class,'delete']);
        Router::post('{id}/update-user-login', [MentorshipController::class,'updateUserLogin']);
    });

    Router::get('teachers', [TeachersController::class,'index']);
    Router::post('teacher/{id}/update-info', [TeachersController::class,'updateInfo']);
});
