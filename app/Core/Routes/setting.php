<?php

use Illuminate\Support\Facades\Route;
use \Core\Setting\Http\Controllers\SettingController;

Route::prefix('app/core/setting')->name('core.setting')->group(function () {
    Route::get('/', [SettingController::class, 'list']);

    Route::get('create', [SettingController::class, 'create'])->name('.create');
    Route::post('store', [SettingController::class, 'store'])->name('.store');

    Route::get('data', [SettingController::class, 'data'])->name('.data');
    Route::post('export', [SettingController::class, 'export'])->name('.export');
    Route::post('import', [SettingController::class, 'import'])->name('.import');

    Route::post('update', [SettingController::class, 'update'])->name('.update');

    Route::post('delete', [SettingController::class, 'delete'])->name('.delete');
});
