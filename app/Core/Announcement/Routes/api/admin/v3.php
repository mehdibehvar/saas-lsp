<?php

use App\Core\Announcement\Http\Controllers\API\V3\Admin\AnnouncementController;
use Illuminate\Support\Facades\Route;

Route::prefix('announcement')->name('announcement.')->middleware('auth:api')->group(function () {
    Route::get('/', [AnnouncementController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [AnnouncementController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [AnnouncementController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [AnnouncementController::class, 'signal'])->name('signal');
    Route::post('/', [AnnouncementController::class, 'store'])->name('store');
    Route::put('/{id}', [AnnouncementController::class, 'update'])->name('update');
    Route::delete('/{id}', [AnnouncementController::class, 'delete'])->name('delete');
});