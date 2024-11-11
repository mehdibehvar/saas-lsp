<?php

use App\Modules\HLMS\Http\Controllers\API\V3\Admin\SectionController;
use App\Modules\HLMS\Http\Controllers\API\V3\Admin\CourseController;
use App\Modules\HLMS\Http\Controllers\API\V3\Admin\LessonController;
use App\Modules\HLMS\Http\Controllers\API\V3\Admin\UserSectionController;
use App\Modules\HLMS\Http\Controllers\API\V3\Admin\ModuleController;
use Illuminate\Support\Facades\Route;

Route::prefix('section')->name('section.')->middleware('auth:api')->group(function () {
    Route::get('/', [SectionController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [SectionController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [SectionController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [SectionController::class, 'signal'])->name('signal');
    Route::post('/', [SectionController::class, 'store'])->name('store');
    Route::put('/{id}', [SectionController::class, 'update'])->name('update');
    Route::delete('/{id}', [SectionController::class, 'delete'])->name('delete');
});
Route::prefix('course')->name('course.')->middleware('auth:api')->group(function () {
    Route::get('/', [CourseController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [CourseController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [CourseController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [CourseController::class, 'signal'])->name('signal');
    Route::post('/', [CourseController::class, 'store'])->name('store');
    Route::put('/{id}', [CourseController::class, 'update'])->name('update');
    Route::delete('/{id}', [CourseController::class, 'delete'])->name('delete');
});
Route::prefix('lesson')->name('lesson.')->middleware('auth:api')->group(function () {
    Route::get('/', [LessonController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [LessonController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [LessonController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [LessonController::class, 'signal'])->name('signal');
    Route::post('/', [LessonController::class, 'store'])->name('store');
    Route::put('/{id}', [LessonController::class, 'update'])->name('update');
    Route::delete('/{id}', [LessonController::class, 'delete'])->name('delete');
});
Route::prefix('user-section')->name('user-section.')->middleware('auth:api')->group(function () {
    Route::get('/', [UserSectionController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [UserSectionController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [UserSectionController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [UserSectionController::class, 'signal'])->name('signal');
    Route::post('/', [UserSectionController::class, 'store'])->name('store');
    Route::put('/{id}', [UserSectionController::class, 'update'])->name('update');
    Route::delete('/{id}', [UserSectionController::class, 'delete'])->name('delete');
});
Route::prefix('module')->name('module.')->middleware('auth:api')->group(function () {
    Route::get('/', [ModuleController::class, 'index'])->name('index');
    Route::get('/{id}', [ModuleController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [ModuleController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [ModuleController::class, 'signal'])->name('signal');
    Route::post('/', [ModuleController::class, 'store'])->name('store');
    Route::put('/{id}', [ModuleController::class, 'update'])->name('update');
    Route::delete('/{id}', [ModuleController::class, 'delete'])->name('delete');
});