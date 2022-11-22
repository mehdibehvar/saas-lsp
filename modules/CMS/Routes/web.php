<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use Illuminate\Support\Facades\Route;

Route::prefix('cms')->group(function () {
    Route::prefix('post')->group(function () {
        Route::get('list', function () {
            return app_view('module.cms.post.list');
        })->name('cms-post-list');
        Route::get('list/add', function () {
            return app_view('module.cms.post.form-add');
        })->name('cms-post-add');
        Route::get('list/{id}/edit', function () {
            return app_view('module.cms.post.form-edit');
        })->name('cms-post-edit');
    });
    Route::get('comments', function () {
        return app_view('module.cms.comment.list');
    })->name('cms-comment');
    Route::get('reports', function () {
        return app_view('module.cms.reports');
    })->name('cms-reports');
    Route::get('setting', function () {
        return app_view('module.cms.setting');
    })->name('cms-setting');
});
