<?php

use App\Modules\LMS\QC\Http\Controllers\API\V3\Client\ReviewController;
use Illuminate\Support\Facades\Route;

Route::prefix('review')->name('review.')->group(function () {
    Route::get('/', [ReviewController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [ReviewController::class, 'show'])->name('index');
    Route::post('/', [ReviewController::class, 'store'])->name('store');
});
