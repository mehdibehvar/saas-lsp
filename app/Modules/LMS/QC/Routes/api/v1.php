<?php

use Illuminate\Support\Facades\Route;
use App\Modules\LMS\QC\Http\Controllers\API\V1\ReviewController as APIReviewController;

Route::prefix('v1/lms/review')->group(function () {
    Route::get('{id}', [APIReviewController::class, 'find']);
    Route::get('{id}/{type}', [APIReviewController::class, 'getByType']);
    Route::get('{id}/item/stats', [APIReviewController::class, 'stats']);
    Route::get('', [APIReviewController::class, 'list']);
    Route::post('', [APIReviewController::class, 'create'])->middleware('auth:sanctum');
    Route::put('', [APIReviewController::class, 'update'])->middleware('auth:sanctum');
});
