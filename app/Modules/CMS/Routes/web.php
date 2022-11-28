<?php

use Illuminate\Support\Facades\Route;

Route::prefix('cms')->name('cms.')->group(function () {
    Route::get('/', 'CMSController@index');
    Route::resource('categories', \Modules\CMS\Http\Controllers\Web\TermCategoriesController::class)->except('show');
    Route::resource('tags', \Modules\CMS\Http\Controllers\Web\TermTagsController::class)->except('show');
});
