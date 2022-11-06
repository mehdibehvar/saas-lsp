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
    Route::get('/', 'CMSController@index');
    Route::get('categories/create', [\Modules\CMS\Http\Controllers\TermController::class, 'create'])->name('categories.create');
    Route::post('categories', [\Modules\CMS\Http\Controllers\TermController::class, 'store'])->name('categories.store');
    Route::get('categories/{category}/edit', [\Modules\CMS\Http\Controllers\TermController::class, 'edit'])->name('categories.edit');
    Route::put('categories/{category}', [\Modules\CMS\Http\Controllers\TermController::class, 'update'])->name('categories.update');
});
