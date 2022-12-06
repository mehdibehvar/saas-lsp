<?php

use Illuminate\Support\Facades\Route;

Route::prefix('cms')->name('cms.')->group(function () {
    Route::resource('categories', \Core\Term\Http\Controllers\CategoryController::class)->except('show');
    Route::resource('tags', \Core\Term\Http\Controllers\TagController::class)->except('show');
});
