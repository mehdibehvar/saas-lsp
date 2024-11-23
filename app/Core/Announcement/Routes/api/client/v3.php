<?php

use App\Core\Announcement\Http\Controllers\API\V3\Client\AnnouncementController;
use Illuminate\Support\Facades\Route;

Route::prefix('announcement')->name('announcement.')->group(function () {
    Route::get('/', [AnnouncementController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [AnnouncementController::class, 'show'])->name('show');
    Route::patch('/{id}', [AnnouncementController::class, 'signal'])->name('signal')->middleware('auth:api');
});