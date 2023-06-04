<?php

use Illuminate\Support\Facades\Route;
use App\Modules\LMS\QC\Http\Controllers\API\V1\ReviewController as APIReviewController;
use App\Modules\LMS\QC\Http\Controllers\Review\ReviewController;

Route::prefix('v1/lms/review')->group(function () {
    Route::get('{id}', [APIReviewController::class, 'find']);
    Route::get('', [APIReviewController::class, 'list']);
    Route::post('', [ReviewController::class, 'add'])->middleware('auth:sanctum');
});
