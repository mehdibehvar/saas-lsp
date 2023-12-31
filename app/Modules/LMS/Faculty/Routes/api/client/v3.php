<?php

use App\Modules\LMS\Faculty\Http\Controllers\API\V3\Client\FacultyController;
use Illuminate\Support\Facades\Route;

Route::prefix('faculty')->name('faculty.')->group(function () {
    Route::get('/', [FacultyController::class, 'index'])->name('index');
    Route::get('/{id}', [FacultyController::class, 'show'])->name('show');
    Route::patch('/{id}', [FacultyController::class, 'signal'])->name('signal')->middleware('auth:api');
});