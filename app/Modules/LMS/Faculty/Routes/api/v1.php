<?php

use Illuminate\Support\Facades\Route;
use App\Modules\LMS\Faculty\Http\Controllers\API\FacultyStatsController;

Route::prefix('v1/lms/faculty')->group(function () {
    Route::get('rich', [FacultyStatsController::class, 'rich']);
    Route::get('teachers/stats', [FacultyStatsController::class, 'teachersStats']);
    Route::get('mentors/stats', [FacultyStatsController::class, 'mentorsStats']);
});
