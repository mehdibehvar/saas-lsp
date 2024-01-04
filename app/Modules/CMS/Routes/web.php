<?php

use App\Modules\CMS\Http\Controllers\HookController;
use Illuminate\Support\Facades\Route;
use App\Modules\CMS\Http\Controllers\PostController;

Route::prefix('cms/post')->name('cms.post.')->group(function () {

    Route::get('list', [PostController::class, 'list'])->name('list');

    Route::get('add', [PostController::class, 'add'])->name('add');

    Route::post('create', [PostController::class, 'create'])->name('create');

    Route::get('{post}/edit', [PostController::class, 'edit'])->name('edit');

    Route::get('{post}/show', [PostController::class, 'show'])->name('show');

    Route::post('{post}/update', [PostController::class, 'update'])->name('update');

    Route::post('{post}/featured', [PostController::class, 'featuredPost'])->name('featured');

    Route::post('{post}/uploadMedia', [PostController::class, 'uploadMedia'])->name('upload.media');

    Route::post('{attachment}/updateMediaStatus', [PostController::class, 'updateMediaStatus'])->name('update.media.status');

    Route::post('{post}/partialUpdate', [PostController::class, 'partialUpdate'])->name('partial.update');

    Route::post('{post}/delete', [PostController::class, 'delete'])->name('delete');
});

Route::prefix('cms/hook')->name('cms.hook.')->group(function () {

    Route::get('list', [HookController::class, 'list'])->name('list');

    Route::get('add', [HookController::class, 'add'])->name('add');
    Route::get('add/new', [HookController::class, 'addNew'])->name('add.new');

    Route::post('create', [HookController::class, 'create'])->name('create');

    Route::get('{hook}/edit', [HookController::class, 'edit'])->name('edit');
    Route::get('{hook}/edit/new', [HookController::class, 'editNew'])->name('edit.new');

    Route::post('{hook}/update', [HookController::class, 'update'])->name('update');

    Route::post('{hook}/delete', [HookController::class, 'delete'])->name('delete');

    Route::get('{hook}/excel', [HookController::class, 'exportExcel'])->name('excel');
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

Route::prefix('me/income')->name('me.income.')->group(function () {
    Route::get('list', function () {
        return view('modules.me.income.list');
    })->name('list');
});
