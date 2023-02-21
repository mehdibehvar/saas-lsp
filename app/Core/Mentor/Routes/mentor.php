<?php

// Teacher && Mentor routes.
use Illuminate\Support\Facades\Route;
use App\Core\Mentor\Http\Controllers\MentorshipController;
use App\Core\Mentor\Http\Controllers\TeacherController;


Route::prefix('lms/mentor')->name('lms.mentor.')->group(function () {
    Route::get('list', [MentorshipController::class, 'index'])->name('list');
    Route::post('assign', [MentorshipController::class, 'assign'])->name('assign');

    Route::put('{user:id}/change-level', [MentorshipController::class, 'changeLevel'])->name('change-level');
    Route::put('{user:id}/set-assistant', [MentorshipController::class, 'setAssistant'])->name('set-assistant');
    Route::delete('{user:id}/delete', [MentorshipController::class, 'delete'])->name('delete');
    Route::put('{user:id}/update-user-slug', [MentorshipController::class, 'updateUserLogin'])->name('update-user-slug');
});

//Route::get('teachers', [TeacherController::class, 'index']);
//Route::post('teacher/{id}/update-info', [TeacherController::class, 'updateInfo']);
