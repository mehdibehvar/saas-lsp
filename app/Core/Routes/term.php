<?php

use Illuminate\Support\Facades\Route;

Route::prefix('cms')->name('cms.')->group(function () {
    Route::resource('categories', \Core\Term\Http\Controllers\CategoryController::class)->except('show');
    // Route::resource('tags', \Core\Term\Http\Controllers\TagController::class)->except('show');
});

Route::prefix('app/core/term')->name('core.term.')->group(function () {
    Route::get('list', [\Core\Term\Http\Controllers\TermController::class, 'list'])->name('list');
});

