<?php

use Illuminate\Support\Facades\Route;
use App\Modules\LMS\Faculty\Http\Controllers\TeacherController;

Route::prefix('lms/teacher')->name('lms.teacher.')->group(function () {
    Route::get('list', [TeacherController::class, 'index'])->name('list');
    Route::put('{user:id}/update', [TeacherController::class, 'update'])->name('update');
});
