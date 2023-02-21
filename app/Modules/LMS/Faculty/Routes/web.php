<?php

use Illuminate\Support\Facades\Route;
use App\Modules\LMS\Faculty\Http\Controllers\TeacherController;
use App\Modules\LMS\Faculty\Http\Controllers\MentorController;

Route::prefix('lms/teacher')->name('lms.teacher.')->group(function () {
    Route::get('list', [TeacherController::class, 'index'])->name('list');
    Route::put('{user:id}/update', [TeacherController::class, 'update'])->name('update');
});


Route::prefix('lms/mentor')->name('lms.mentor.')->group(function () {
    Route::get('list', [MentorController::class, 'index'])->name('list');
    Route::post('assign-mentor-to-a-product', [MentorController::class, 'assignMentorToAProduct'])->name('assign-mentor-to-a-product');

    Route::put('{faculty:id}/change-level', [MentorController::class, 'changeLevel'])->name('change-level');
    Route::put('{faculty:id}/set-assistant', [MentorController::class, 'setAssistant'])->name('set-assistant');
    Route::delete('{faculty:id}/delete', [MentorController::class, 'delete'])->name('delete');
    Route::put('{faculty:id}/update-user-slug', [MentorController::class, 'updateUserSlug'])->name('update-user-slug');
});

//Route::get('teachers', [TeacherController::class, 'index']);
//Route::post('teacher/{id}/update-info', [TeacherController::class, 'updateInfo']);
