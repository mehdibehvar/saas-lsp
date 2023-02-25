<?php

use Illuminate\Support\Facades\Route;
use App\Modules\CMS\Http\Controllers\PostController;


Route::prefix('app/cms/post')->name('cms.post.')->group(function () {

    Route::get('list', [PostController::class, 'list'])->name('list');

    Route::get('add', [PostController::class, 'add'])->name('add');

    Route::post('create', [PostController::class, 'create'])->name('create');

    Route::get('{post}/edit', [PostController::class, 'edit'])->name('edit');

    Route::post('{post}/update', [PostController::class, 'update'])->name('update');

    Route::post('{post}/partialUpdate', [PostController::class, 'partialUpdate'])->name('partial.update');

    Route::post('{post}/delete', [PostController::class, 'delete'])->name('delete');
});

Route::prefix('app/cms')->name('cms.')->group(function () {
    Route::get('reports', function () {
        return app_view('module.cms.reports');
    })->name('reports');
    Route::get('setting', function () {
        return app_view('module.cms.setting');
    })->name('setting');
});

Route::prefix('app/cms/content-calendar')->name('cms.')->group(function () {
    Route::get('/', [PostController::class, 'contentCalendar'])->name('content.calendar.list');
});

Route::prefix('app/core/meet')->name('core.meet.')->group(function () {
    Route::get('list', function () {
        return app_view('module.core.meet.list');
    })->name('list');
});

Route::prefix('app/core/action-log')->name('core.action.log.')->group(function () {
    Route::get('list', function () {
        abort(404, 'The view page is not ready yet');
        return app_view('module.core.action-log.list');
    })->name('list');
});

Route::prefix('app/core')->name('core.')->group(function () {
    Route::get('reports', function () {
        return app_view('module.core.reports');
    })->name('reports');
//    Route::get('setting', function () {
//        return app_view('module.core.setting');
//    })->name('setting');
});

Route::prefix('app/me')->name('me.')->group(function () {
    Route::get('profile', function () {
        return app_view('module.me.profile.base');
    })->name('profile');
});

Route::prefix('app/me/enrollment')->name('me.enrollment.')->group(function () {
    Route::get('list', function () {
        return app_view('module.me.enrollment.list');
    })->name('list');
    Route::get('/{id}/screen', function () {
        return app_view('module.me.enrollment.screen');
    })->name('screen');
});

Route::prefix('app/me/income')->name('me.income.')->group(function () {
    Route::get('list', function () {
        return app_view('module.me.income.list');
    })->name('list');
});
