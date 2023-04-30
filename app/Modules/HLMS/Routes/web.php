<?php

use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Lesson;
use App\Modules\HLMS\Entities\Module;
use App\Modules\HLMS\Entities\Section;
use App\Modules\HLMS\Http\Controllers\CourseController;
use App\Modules\HLMS\Http\Controllers\LessonController;
use App\Modules\HLMS\Http\Controllers\ModuleController;
use App\Modules\HLMS\Http\Controllers\SectionController;
use Illuminate\Support\Facades\Route;

Route::prefix('hlms/course')
    ->name('hlms.course.')
    ->group(function () {
        Route::get('list', [CourseController::class, 'list'])
            ->can('viewAny', Course::class)
            ->name('list');

        Route::post('add', [CourseController::class, 'createOrUpdate'])
            ->can('create', Course::class)
            ->name('store');

        Route::post('{course}/edit', [CourseController::class, 'createOrUpdate'])
            ->can('update', 'course')
            ->name('update');

        Route::get('{course}/screen', [CourseController::class, 'screen'])
            ->can('view', 'course')
            ->name('screen');

        Route::post('{course}/delete', [CourseController::class, 'delete'])
            ->can('delete', 'course')
            ->name('delete');
    });

Route::prefix('hlms/module')
    ->name('hlms.module.')
    ->group(function () {
        Route::get('list', [ModuleController::class, 'list'])
            ->can('viewAny', Module::class)
            ->name('list');

        Route::get('add', [ModuleController::class, 'add'])
            ->can('create', Module::class)
            ->name('add');

        Route::post('add', [ModuleController::class, 'createOrUpdate'])
            ->can('create', Module::class)
            ->name('store');

        Route::get('{module}/edit', [ModuleController::class, 'edit'])
            ->can('update', 'module')
            ->name('edit');

        Route::post('{module}/edit', [ModuleController::class, 'createOrUpdate'])
            ->can('update', 'module')
            ->name('update');

        Route::post('{module}/delete', [ModuleController::class, 'delete'])
            ->can('delete', 'module')
            ->name('delete');
    });

Route::prefix('hlms/lesson')
    ->name('hlms.lesson.')
    ->group(function () {
        Route::get('list', [LessonController::class, 'list'])
            ->can('viewAny', Lesson::class)
            ->name('list');

        Route::get('add', [LessonController::class, 'add'])
            ->can('create', Lesson::class)
            ->name('add');

        Route::post('add', [LessonController::class, 'createOrUpdate'])
            ->can('create', Lesson::class)
            ->name('store');

        Route::get('{lesson}/edit', [LessonController::class, 'edit'])
            ->can('update', 'lesson')
            ->name('edit');

        Route::post('{lesson}/edit', [LessonController::class, 'createOrUpdate'])
            ->can('update', 'lesson')
            ->name('update');

        Route::post('{lesson}/delete', [LessonController::class, 'delete'])
            ->can('delete', 'lesson')
            ->name('delete');
    });

Route::prefix('hlms/section')
    ->name('hlms.section.')
    ->group(function () {
        Route::get('list', [SectionController::class, 'list'])
            ->can('viewAny', Section::class)
            ->name('list');

        Route::get('add', [SectionController::class, 'add'])
            ->can('create', Section::class)
            ->name('add');

        Route::post('add', [SectionController::class, 'createOrUpdate'])
            ->can('create', Section::class)
            ->name('store');

        Route::get('{section}/edit', [SectionController::class, 'edit'])
            ->can('update', 'section')
            ->name('edit');

        Route::post('{section}/edit', [SectionController::class, 'createOrUpdate'])
            ->can('update', 'section')
            ->name('update');

        Route::post('{section}/delete', [SectionController::class, 'delete'])
            ->can('delete', 'section')
            ->name('delete');
    });
