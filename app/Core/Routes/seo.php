<?php

use Illuminate\Support\Facades\Route;


Route::prefix('app/core/seo')->name('core.seo.')->group(function () {
    Route::get('add', [\Core\Seo\Http\Controllers\SeoController::class, 'add'])->name('add');
    Route::post('create', [\Core\Seo\Http\Controllers\SeoController::class, 'create'])->name('create');
});
