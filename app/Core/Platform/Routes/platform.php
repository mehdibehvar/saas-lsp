<?php

use App\Core\Platform\Entities\Theme;
use App\Core\Platform\Http\Controllers\ThemeController;
use Illuminate\Support\Facades\Route;
use App\Core\Platform\Http\Controllers\PlatformController;
use App\Core\Platform\Http\Controllers\MonitoringController;
use App\Core\Platform\Http\Controllers\SettingController;

Route::get('core/setting/{module}', [SettingController::class, 'list'])
    ->name('core.setting');

Route::prefix('platform/setting')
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

Route::prefix('platform/theme')
    ->name('platform.theme.')
    ->group(function () {
        Route::get('list', [ThemeController::class, 'list'])
            ->can('viewAny', Theme::class)
            ->name('list');

        Route::get('add', [ThemeController::class, 'add'])
            ->can('create', Theme::class)
            ->name('add');
        Route::post('store', [ThemeController::class, 'createOrUpdate'])
            ->can('create', Theme::class)
            ->name('store');

        Route::get('{theme}/edit', [ThemeController::class, 'edit'])
            ->can('update', 'theme')
            ->name('edit');
        Route::post('{theme}/update', [ThemeController::class, 'createOrUpdate'])
            ->can('update', 'theme')
            ->name('update');

        Route::post('{theme}/current-change', [ThemeController::class, 'currentChange'])
            ->can('currentChange', 'theme')
            ->name('currentChange');

        Route::post('{theme}/duplicate', [ThemeController::class, 'duplicate'])
            ->can('create', Theme::class)
            ->name('duplicate');

        Route::post('{theme}/delete', [ThemeController::class, 'delete'])
            ->can('delete', 'theme')
            ->name('delete');
    });

Route::prefix('platform/module')->name('platform.module.')->group(function () {
    Route::get('management', [PlatformController::class, 'management'])
        ->name('management');

    //Route::post('store', [PlatformController::class, 'store'])
    //    ->name('store');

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

Route::prefix('platform/monitoring')->name('platform.monitoring.')->group(function () {
    Route::get('manage', [MonitoringController::class, 'management'])->name('management');
});
