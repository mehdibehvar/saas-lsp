<?php

use Illuminate\Support\Facades\Route;


Route::prefix('app/core/comment')->name('core.comment.')->group(function () {
    Route::get('list', function () {
        return app_view('module.cms.comment.list');
    })->name('list');
});
