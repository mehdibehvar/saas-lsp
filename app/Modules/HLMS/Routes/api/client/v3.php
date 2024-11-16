<?php

use App\Modules\HLMS\Http\Controllers\API\V3\Client\SectionController;
use App\Modules\HLMS\Http\Controllers\API\V3\Client\CourseController;
use App\Modules\HLMS\Http\Controllers\API\V3\Client\LessonController;
use App\Modules\HLMS\Http\Controllers\API\V3\Client\UserSectionController;
use App\Modules\HLMS\Http\Controllers\API\V3\Client\ModuleController;
use Illuminate\Support\Facades\Route;

Route::prefix('section')->name('section.')->group(function () {
    Route::get('/', [SectionController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [SectionController::class, 'show'])->name('show');
    Route::patch('/{id}', [SectionController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('course')->name('course.')->group(function () {
    Route::get('/', [CourseController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [CourseController::class, 'show'])->name('show');
    Route::patch('/{id}', [CourseController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('lesson')->name('lesson.')->group(function () {
    Route::get('/', [LessonController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [LessonController::class, 'show'])->name('show');
    Route::patch('/{id}', [LessonController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('user-section')->name('user-section.')->group(function () {
    Route::get('/', [UserSectionController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [UserSectionController::class, 'show'])->name('show');
    Route::patch('/{id}', [UserSectionController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('module')->name('module.')->group(function () {
    Route::get('/', [ModuleController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [ModuleController::class, 'show'])->name('show');
    Route::patch('/{id}', [ModuleController::class, 'signal'])->name('signal')->middleware('auth:api');
});