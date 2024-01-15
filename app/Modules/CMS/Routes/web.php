<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

use App\Modules\CMS\Http\Controllers\HookController;
use App\Modules\CMS\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::prefix('cms/post')->name('cms.post.')->group(static function (): void {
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

Route::prefix('cms/hook')->name('cms.hook.')->group(static function (): void {
    Route::get('list', [HookController::class, 'list'])->name('list');
    Route::get('add', [HookController::class, 'addOrEdit'])->name('add');
    Route::get('{hook}/edit', [HookController::class, 'addOrEdit'])->name('edit');
    Route::get('{hook}/download', [HookController::class, 'download'])->name('download')->withoutMiddleware('dash.auth');
    Route::post('create', [HookController::class, 'create'])->name('create');
    Route::post('{hook}/update', [HookController::class, 'update'])->name('update');
    Route::post('{hook}/delete', [HookController::class, 'delete'])->name('delete');
    Route::get('{hook}/export-log', [HookController::class, 'exportLog'])->name('excel');
});

Route::prefix('cms')->name('cms.')->group(static function (): void {
    Route::get('reports', static function () {
        return view('modules.cms.reports');
    })->name('reports');
    Route::get('setting', static function () {
        return view('modules.cms.setting');
    })->name('setting');
});

Route::prefix('cms/content-calendar')->name('cms.')->group(static function (): void {
    Route::get('/', [PostController::class, 'contentCalendar'])->name('content.calendar.list');
});

Route::prefix('core/action-log')->name('core.action.log.')->group(static function (): void {
    Route::get('list', static function () {
        abort(404, 'The view page is not ready yet');

        return view('modules.core.action-log.list');
    })->name('list');
});

Route::prefix('core')->name('core.')->group(static function (): void {
    Route::get('reports', static function () {
        return view('modules.core.reports');
    })->name('reports');
    //    Route::get('setting', function () {
    //        return view('modules.core.setting');
    //    })->name('setting');
});

Route::prefix('me/income')->name('me.income.')->group(static function (): void {
    Route::get('list', static function () {
        return view('modules.me.income.list');
    })->name('list');
});
