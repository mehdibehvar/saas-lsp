<?php

/*
|--------------------------------------------------------------------------
| Web Term Core Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::prefix('cms')->name('cms.')->group(function () {
    Route::resource('categories', \Core\Term\Http\Controllers\Web\TermCategoriesController::class)->except('show');
    Route::resource('tags', \Core\Term\Http\Controllers\Web\TermTagsController::class)->except('show');
});
