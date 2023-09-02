<?php

use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Lesson;
use App\Modules\HLMS\Entities\Module;
use App\Modules\HLMS\Entities\Section;
use App\Modules\HLMS\Http\Controllers\CourseController;
use App\Modules\HLMS\Http\Controllers\EnrollmentController;
use App\Modules\HLMS\Http\Controllers\Front\BookmarkCourseController;
use App\Modules\HLMS\Http\Controllers\Front\CourseController as FrontCourseController;
use App\Modules\HLMS\Http\Controllers\HlmsAnswersController;
use App\Modules\HLMS\Http\Controllers\LessonController;
use App\Modules\HLMS\Http\Controllers\MetadataCourseController;
use App\Modules\HLMS\Http\Controllers\ModuleController;
use App\Modules\HLMS\Http\Controllers\SectionController;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use Illuminate\Support\Facades\Route;

Route::prefix('hlms/course')
    ->name('hlms.course.')
    ->group(function () {
        Route::get('list', [CourseController::class, 'list'])
            ->can('viewAny', Course::class)
            ->name('list');

        Route::get('get-for-select', [CourseController::class, 'getForSelect'])
            ->can('viewAny', Course::class)
            ->name('getForSelect');

        Route::post('add', [CourseController::class, 'createOrUpdate'])
            ->can('create', Course::class)
            ->name('store');

        Route::get('{course}/screen', [CourseController::class, 'screen'])
            ->can('view', 'course')
            ->name('screen');

        Route::post('{course}/edit', [CourseController::class, 'createOrUpdate'])
            ->can('update', 'course')
            ->name('update');

        Route::post('{course}/delete', [CourseController::class, 'delete'])
            ->can('delete', 'course')
            ->name('delete');
    });

// Course metadata
Route::prefix('hlms/course')
    ->name('hlms.course.')
    ->group(function () {
        Route::get('{course}/metadata', [MetadataCourseController::class, 'edit'])
            ->can('update', 'course')
            ->name('metadata');

        Route::put('{course}/calendar', [MetadataCourseController::class, 'uploadCalendar'])
            ->can('update', 'course')
            ->name('update-calendar');

        Route::put('{course}/banner', [MetadataCourseController::class, 'uploadBanner'])
            ->can('update', 'course')
            ->name('update-banner');

        Route::put('{course}/intro-video', [MetadataCourseController::class, 'uploadIntroVideo'])
            ->can('update', 'course')
            ->name('update-intro-video');

        Route::put('{course}/catalogue', [MetadataCourseController::class, 'uploadCatalogue'])
            ->can('update', 'course')
            ->name('update-catalogue');

        Route::put('{course}/color', [MetadataCourseController::class, 'setColor'])
            ->can('update', 'course')
            ->name('update-icon-color');
    });

Route::prefix('hlms/module')
    ->name('hlms.module.')
    ->group(function () {
        Route::post('add', [ModuleController::class, 'createOrUpdate'])
            ->can('create', Module::class)
            ->name('store');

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
        Route::post('add', [LessonController::class, 'createOrUpdate'])
            ->can('create', Lesson::class)
            ->name('store');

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

// Manage subscriber
Route::prefix('hlms/subscription')
    ->name('hlms.subscription.')
    ->group(function () {
        Route::get('list', [EnrollmentController::class, 'list'])
            ->can('viewAny', Enrollment::class)
            ->name('list');

        Route::get('get-for-select', [EnrollmentController::class, 'getForSelect'])
            ->can('viewAny', Enrollment::class)
            ->name('getForSelect');

        Route::post('add', [EnrollmentController::class, 'createOrUpdate'])
            ->can('create', Enrollment::class)
            ->name('store');

        Route::post('{enrollment}/edit', [EnrollmentController::class, 'createOrUpdate'])
            ->can('update', 'enrollment')
            ->name('update');

        Route::post('{enrollment}/delete', [EnrollmentController::class, 'delete'])
            ->can('delete', 'enrollment')
            ->name('delete');
    });

// Manage subscriber quiz answers
Route::prefix('hlms/answersheet')
    ->name('hlms.answersheet.')
    ->group(function () {
        Route::get('list', [HlmsAnswersController::class, 'list'])
//            ->can('viewAny', Persona::class)
            ->name('list');
    });

// Show the course to the subscriber
Route::prefix('hlms')
    ->name('hlms.')
    ->group(function () {
        Route::get('{course:slug}', [FrontCourseController::class, 'toShow'])
            ->name('toShow');

        Route::get('{course:slug}/completed', [FrontCourseController::class, 'courseCompleted'])
            ->name('completed');

        Route::get('{course:slug}/bookmarks', [BookmarkCourseController::class, 'list'])
            ->can('bookmarks', Course::class.',course')
            ->name('show.bookmarks');

        Route::get('{course:slug}/{lesson}', [FrontCourseController::class, 'show'])
            ->can('show', Course::class.',course,lesson')
            ->name('show');

        Route::post('{course:slug}/{section}', [FrontCourseController::class, 'completedSection'])
            ->can('completed', Section::class.',section,course')
            ->name('completedSection');
    });
