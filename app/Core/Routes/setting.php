<?php

use Illuminate\Support\Facades\Route;


Route::prefix('app/core/setting')->name('core.setting')->group(function () {
    Route::get('/', [\Core\Setting\Http\Controllers\SettingController::class, 'list']);

    Route::post('update', [\Core\Setting\Http\Controllers\SettingController::class, 'update'])->name('.update');
});
