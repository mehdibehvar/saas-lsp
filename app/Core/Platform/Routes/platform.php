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

use Illuminate\Support\Facades\Route;
use App\Core\Platform\Http\Controllers\PlatformController;
use App\Core\Platform\Http\Controllers\MonitoringController;
use App\Core\Platform\Http\Controllers\SettingController;

Route::get('app/core/setting/{module}', [SettingController::class, 'list'])->name('core.setting');

Route::prefix('app/platform/setting')->name('platform.setting.')->group(function () {

    Route::get('manage', [SettingController::class, 'management'])->name('management');

    Route::post('store', [SettingController::class, 'store'])->name('store');

    Route::post('export', [SettingController::class, 'export'])->name('export');
    Route::post('import', [SettingController::class, 'import'])->name('import');

    Route::post('update', [SettingController::class, 'update'])->name('update');

    Route::post('flush', [SettingController::class, 'flush'])->name('flush');
});

Route::get('app/platform/appearance', function () {
    return app_view('module.core.platform.appearance.list');
})->name('platform.appearance');

Route::get('app/platform/appearance/{id}/edit', function () {
    return app_view('module.core.platform.appearance.edit-form');
})->name('platform.appearance.edit');

Route::prefix('app/platform/module')->name('platform.module.')->group(function () {

    Route::get('management', [PlatformController::class, 'management'])->name('management');

    Route::post('store', [PlatformController::class, 'store'])->name('store');

    Route::post('export', [PlatformController::class, 'export'])->name('export');
    Route::post('import', [PlatformController::class, 'import'])->name('import');

    Route::get('{module}/edit', [PlatformController::class, 'edit'])->name('edit');
    Route::post('{module}/update', [PlatformController::class, 'update'])->name('update');

    Route::post('{module}/delete', [PlatformController::class, 'delete'])->name('delete');
    Route::post('flush', [PlatformController::class, 'flush'])->name('flush');

    Route::post('auto-fetch', [PlatformController::class, 'autoFetch'])->name('auto.fetch');
    Route::post('reset-factory', [PlatformController::class, 'resetFactory'])->name('reset.factory');
});

Route::prefix('app/platform/monitoring')->name('platform.monitoring.')->group(function () {
    Route::get('manage', [MonitoringController::class, 'management'])->name('management');
});
