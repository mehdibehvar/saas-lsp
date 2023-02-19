<?php

use Illuminate\Support\Facades\Route;
use App\Core\Seo\Http\Controllers\SeoController;

Route::prefix('app/core/seo')->name('core.seo.')->group(function () {
    Route::get('add', [SeoController::class, 'add'])->name('add');
    Route::post('create', [SeoController::class, 'create'])->name('create');
});
