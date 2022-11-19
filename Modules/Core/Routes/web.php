<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Teacher && Mentor routes.
use Illuminate\Support\Facades\Route;
use Modules\Core\Http\Controllers\MentorshipController;
use Modules\Core\Http\Controllers\TeachersController;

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
