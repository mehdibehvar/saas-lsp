<?php

use Illuminate\Support\Facades\Route;
use App\Modules\CMS\Http\Controllers\PostController;


Route::prefix('cms/post')->name('cms.post.')->group(function () {

    Route::get('list', [PostController::class, 'list'])->name('list');

    Route::get('add', [PostController::class, 'add'])->name('add');

    Route::post('create', [PostController::class, 'create'])->name('create');

    Route::get('{post}/edit', [PostController::class, 'edit'])->name('edit');

    Route::post('{post}/update', [PostController::class, 'update'])->name('update');

    Route::post('{post}/partialUpdate', [PostController::class, 'partialUpdate'])->name('partial.update');

    Route::post('{post}/delete', [PostController::class, 'delete'])->name('delete');
});

Route::prefix('cms')->name('cms.')->group(function () {
    Route::get('reports', function () {
        return view('modules.cms.reports');
    })->name('reports');
    Route::get('setting', function () {
        return view('modules.cms.setting');
    })->name('setting');
});

Route::prefix('cms/content-calendar')->name('cms.')->group(function () {
    Route::get('/', [PostController::class, 'contentCalendar'])->name('content.calendar.list');
});

Route::prefix('core/meet')->name('core.meet.')->group(function () {
    Route::get('list', function () {
        return view('modules.core.meet.list');
    })->name('list');
});

Route::prefix('core/action-log')->name('core.action.log.')->group(function () {
    Route::get('list', function () {
        abort(404, 'The view page is not ready yet');
        return view('modules.core.action-log.list');
    })->name('list');
});

Route::prefix('core')->name('core.')->group(function () {
    Route::get('reports', function () {
        return view('modules.core.reports');
    })->name('reports');
//    Route::get('setting', function () {
//        return view('modules.core.setting');
//    })->name('setting');
});

Route::prefix('me')->name('me.')->group(function () {
    Route::get('profile', function () {
        return view('modules.me.profile.base');
    })->name('profile');
});

Route::prefix('me/enrollment')->name('me.enrollment.')->group(function () {
    Route::get('list', function () {
        return view('modules.me.enrollment.list');
    })->name('list');
    Route::get('/{id}/screen', function () {
        return view('modules.me.enrollment.screen');
    })->name('screen');
});

Route::prefix('me/income')->name('me.income.')->group(function () {
    Route::get('list', function () {
        return view('modules.me.income.list');
    })->name('list');
});
