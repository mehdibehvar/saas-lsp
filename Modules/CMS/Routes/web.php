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

Route::prefix('cms')->name('cms.')->group(function () {
    Route::get('/', [\Modules\CMS\Http\Controllers\Web\CMSController::class, 'index']);
    Route::resource('categories', \Modules\CMS\Http\Controllers\Web\TermCategoriesController::class)->except('show');
    Route::resource('tags', \Modules\CMS\Http\Controllers\Web\TermTagsController::class)->except('show');
    Route::resource('posts', \Modules\CMS\Http\Controllers\Web\PostsController::class)->except('show');
});
