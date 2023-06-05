<?php

use App\Modules\Marketing\Banner\Http\Controllers\BannerController;
use Illuminate\Support\Facades\Route;


Route::prefix('marketing/banner')->name('marketing.banner.')->group(function () {
    Route::get('list', [BannerController::class, 'list'])->name('list');

    Route::get('add', [BannerController::class, 'add'])->name('add');

    Route::post('create', [BannerController::class, 'create'])->name('create');

    Route::get('{banner}/edit', [BannerController::class, 'edit'])->name('edit');

    Route::post('{banner}/update', [BannerController::class, 'update'])->name('update');

    Route::post('{banner}/delete', [BannerController::class, 'delete'])->name('delete');
});
