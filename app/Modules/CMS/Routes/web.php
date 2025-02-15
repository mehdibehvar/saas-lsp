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

use App\Modules\CMS\Http\Controllers\CalendarController;
use App\Modules\CMS\Http\Controllers\HookController;
use App\Modules\CMS\Http\Controllers\PostController;
use App\Modules\CMS\Http\Controllers\PostShowController;
use App\Modules\CMS\Http\Controllers\PostUpdateController;
use App\Modules\CMS\Http\Controllers\SeriesController;
use Illuminate\Support\Facades\Route;

Route::prefix('cms/post')->name('cms.post.')->group(static function (): void {
    Route::get('list', [PostShowController::class, 'list'])->name('list');
    Route::get('add', [PostShowController::class, 'add'])->name('add');
    // Route::get('{post}/edit', [PostShowController::class, 'edit'])->name('edit');
    Route::post('create', [PostController::class, 'create'])->name('create');
    Route::delete('{post}/delete', [PostController::class, 'delete'])->name('delete');
    Route::put('{post}/update', [PostUpdateController::class, 'update'])->name('update');
    Route::put('{post}/featured', [PostUpdateController::class, 'featuredPost'])->name('featured');
    Route::put('{post}/partial-update', [PostUpdateController::class, 'partialUpdate'])->name('partial.update');
    Route::put('{post}/move-to-trash', [PostUpdateController::class, 'moveToTrash'])->name('move-to-trash');
    Route::get('get-for-select', [PostController::class, 'getForSelect'])->name('getForSelect');
});

Route::prefix('cms/hook')->name('cms.hook.')->group(static function (): void {
    Route::get('list', [HookController::class, 'list'])->name('list');
    Route::get('add', [HookController::class, 'addOrEdit'])->name('add');
    Route::get('{hook}/edit', [HookController::class, 'addOrEdit'])->name('edit');
    Route::get('{hook}/download', [HookController::class, 'download'])->name('download');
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
    Route::get('/', [CalendarController::class, 'contentCalendar'])->name('content.calendar.list');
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

/*
 * Series Management Routes
 *
 * This route group handles all operations related to content series management.
 * All routes are prefixed with 'cms/series' and named with 'cms.series.' prefix.
 */
Route::prefix('cms/series')->name('cms.series.')->group(static function (): void {
    /*
     * Display series listing page
     * GET /cms/series/list
     * Name: cms.series.list
     */
    Route::get('list', [SeriesController::class, 'index'])->name('list');

    /*
     * Display series items page
     * GET /cms/series/{series}/items
     * Name: cms.series.items
     * Parameters:
     *  - series: Series model instance (auto-resolved)
     */
    Route::get('{series}/items', [SeriesController::class, 'items'])->name('items');

    /*
     * Create new series
     * POST /cms/series/create
     * Name: cms.series.create
     */
    Route::post('create', [SeriesController::class, 'store'])->name('create');

    /*
     * Delete existing series (soft delete)
     * POST /cms/series/{series}/delete
     * Name: cms.series.delete
     * Parameters:
     *  - series: Series model instance (auto-resolved)
     */
    Route::post('{series}/delete', [SeriesController::class, 'destroy'])->name('delete');

    /*
     * Update existing series
     * POST /cms/series/{series}/update
     * Name: cms.series.update
     * Parameters:
     *  - series: Series model instance (auto-resolved)
     */
    Route::post('{series}/update', [SeriesController::class, 'update'])->name('update');
});
