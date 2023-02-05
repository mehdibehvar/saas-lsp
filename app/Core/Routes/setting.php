<?php

use Illuminate\Support\Facades\Route;
use \Core\Setting\Http\Controllers\SettingController;

Route::prefix('app/core/setting')->name('core.setting')->group(function () {
    Route::get('/', [SettingController::class, 'list']);

    Route::get('create', [SettingController::class, 'create'])->name('.create');
    Route::post('store', [SettingController::class, 'store'])->name('.store');

    Route::post('update', [SettingController::class, 'update'])->name('.update');
});
