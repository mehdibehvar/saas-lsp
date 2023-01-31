<?php

use Illuminate\Support\Facades\Route;


Route::prefix('app/core/setting')->name('core.setting')->group(function () {
    Route::get('/', [\Core\Setting\Http\Controllers\SettingController::class, 'list']);

    Route::get('create', [\Core\Setting\Http\Controllers\SettingController::class, 'create'])->name('.create');
    Route::post('store', [\Core\Setting\Http\Controllers\SettingController::class, 'store'])->name('.store');

    Route::post('update', [\Core\Setting\Http\Controllers\SettingController::class, 'update'])->name('.update');
});
