<?php

use Illuminate\Support\Facades\Route;
use App\Modules\LMS\Enrollment\Http\Controllers\API\EnrollmentController;

Route::prefix('v1/enrollment')->group(function (){
    Route::get('', [EnrollmentController::class, 'list']);
    Route::get('{id}', [EnrollmentController::class, 'find']);
});
