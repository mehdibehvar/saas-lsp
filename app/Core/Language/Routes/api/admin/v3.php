<?php

use App\Core\Language\Http\Controllers\API\V3\Admin\LanguageController;
use Illuminate\Support\Facades\Route;

Route::prefix('language')->name('language.')->middleware('auth:api')->group(function () {
    Route::get('/', [LanguageController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [LanguageController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [LanguageController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [LanguageController::class, 'signal'])->name('signal');
    Route::post('/', [LanguageController::class, 'store'])->name('store');
    Route::put('/{id}', [LanguageController::class, 'update'])->name('update');
    Route::delete('/{id}', [LanguageController::class, 'delete'])->name('delete');
});