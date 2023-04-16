<?php

use App\Core\Platform\Entities\Theme;
use App\Core\Platform\Http\Controllers\AppearanceController;
use Illuminate\Support\Facades\Route;
use App\Core\Platform\Http\Controllers\PlatformController;
use App\Core\Platform\Http\Controllers\MonitoringController;
use App\Core\Platform\Http\Controllers\SettingController;

Route::get('app/core/setting/{module}', [SettingController::class, 'list'])
    ->name('core.setting');

Route::prefix('app/platform/setting')
    ->name('platform.setting.')
    ->group(function () {
        Route::get('manage', [SettingController::class, 'management'])
            ->name('management');

        Route::post('store', [SettingController::class, 'store'])
            ->name('store');
        Route::post('update', [SettingController::class, 'update'])
            ->name('update');

        Route::post('export', [SettingController::class, 'export'])
            ->name('export');
        Route::post('import', [SettingController::class, 'import'])
            ->name('import');

        Route::post('flush', [SettingController::class, 'flush'])
            ->name('flush');
    });

Route::prefix('app/platform/appearance')
    ->name('platform.appearance.')
    ->group(function () {
        Route::get('list', [AppearanceController::class, 'list'])
            ->can('viewAny', Theme::class)
            ->name('list');

        Route::get('add', [AppearanceController::class, 'add'])
            ->can('create', Theme::class)
            ->name('add');
        Route::post('store', [AppearanceController::class, 'store'])
            ->can('create', Theme::class)
            ->name('store');

        Route::get('{theme}/edit', [AppearanceController::class, 'edit'])
            ->can('update', 'theme')
            ->name('edit');
        Route::post('{theme}/update', [AppearanceController::class, 'update'])
            ->can('update', 'theme')
            ->name('update');
    });

Route::prefix('app/platform/module')->name('platform.module.')->group(function () {
    Route::get('management', [PlatformController::class, 'management'])
        ->name('management');

    Route::post('store', [PlatformController::class, 'store'])
        ->name('store');

    Route::post('export', [PlatformController::class, 'export'])
        ->name('export');
    Route::post('import', [PlatformController::class, 'import'])
        ->name('import');

    Route::get('{module}/edit', [PlatformController::class, 'edit'])
        ->name('edit');
    Route::post('{module}/update', [PlatformController::class, 'update'])
        ->name('update');

    Route::post('{module}/delete', [PlatformController::class, 'delete'])
        ->name('delete');
    Route::post('flush', [PlatformController::class, 'flush'])
        ->name('flush');

    Route::post('auto-fetch', [PlatformController::class, 'autoFetch'])
        ->name('auto.fetch');
    Route::post('reset-factory', [PlatformController::class, 'resetFactory'])
        ->name('reset.factory');
});

Route::prefix('app/platform/monitoring')->name('platform.monitoring.')->group(function () {
    Route::get('manage', [MonitoringController::class, 'management'])->name('management');
});
