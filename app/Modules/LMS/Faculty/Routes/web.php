<?php

use App\Modules\LMS\Faculty\Http\Controllers\FacultyController;
use Illuminate\Support\Facades\Route;

Route::prefix('lms/faculty')->name('lms.faculty.')->group(function () {
    Route::get('{type}/list', [FacultyController::class, 'index'])->name('list');
    Route::put('{id}/update', [FacultyController::class, 'update'])->name('update');
});
