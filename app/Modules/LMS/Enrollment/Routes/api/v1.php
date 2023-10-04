<?php

use Illuminate\Support\Facades\Route;
use App\Modules\LMS\Enrollment\Http\Controllers\API\EnrollmentController;
use App\Modules\LMS\Enrollment\Http\Controllers\API\EnrollmentLogController;

Route::prefix('v1/lms/enrollment')->group(function () {
    Route::get('rich', [EnrollmentController::class, 'rich']);
    Route::get('{id}/start', [EnrollmentController::class, 'start'])->middleware('auth:sanctum');
    Route::get('{id}/resume', [EnrollmentController::class, 'resume'])->middleware('auth:sanctum');
    Route::get('', [EnrollmentController::class, 'list']);
    Route::get('{id}', [EnrollmentController::class, 'find']);
    Route::get('{productItem:id}/product-item', [EnrollmentController::class, 'accessToItem'])->middleware('auth:sanctum');
    Route::put('{enrollment:id}/signal/{id}', [EnrollmentLogController::class, 'signal'])->middleware('auth:sanctum');
    Route::get('{enrollment:id}/logs', [EnrollmentLogController::class, 'logs'])->middleware('auth:sanctum');
    Route::get('{enrollment:id}/item/{itemId}/log', [EnrollmentLogController::class, 'getItemLog']);
    Route::get('{enrollment:id}/chapter/{chapterLog}/log', [EnrollmentLogController::class, 'getChapterLog']);
    Route::get('{enrollment:id}/latest-log', [EnrollmentLogController::class, 'latestLog'])->middleware('auth:sanctum');
    Route::get('{product:id}/product', [EnrollmentController::class, 'getEnrollmentByUserAndProduct'])->middleware('auth:sanctum');
});
