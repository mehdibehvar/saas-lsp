<?php

use App\Modules\LMS\Faculty\Http\Controllers\API\V3\Client\ProductFacultyController;
use Illuminate\Support\Facades\Route;

Route::prefix('faculty')->name('faculty.')->group(function () {
    Route::get('/', [ProductFacultyController::class, 'index'])->name('index');
    Route::get('/{id}', [ProductFacultyController::class, 'show'])->name('show');
});