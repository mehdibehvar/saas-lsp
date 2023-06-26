<?php

use Illuminate\Support\Facades\Route;
use App\Core\Seo\Http\Controllers\SeoController;

Route::prefix('marketing/seo')->name('marketing.seo.')->group(function () {
    Route::get('add', [SeoController::class, 'add'])->name('add');
    Route::post('create', [SeoController::class, 'create'])->name('create');
});
