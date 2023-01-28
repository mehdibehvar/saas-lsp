<?php

use Illuminate\Support\Facades\Route;


Route::prefix('app/core/setting')->name('core.setting.')->group(function () {
    Route::get('edit', [\Core\Setting\Http\Controllers\SettingController::class, 'edit'])->name('edit');

    Route::post('update', [\Core\Setting\Http\Controllers\SettingController::class, 'update'])->name('update');
});
