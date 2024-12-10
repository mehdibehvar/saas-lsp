<?php

use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Entities\Theme;
use App\Core\Platform\Http\Controllers\ServicesSettingController;
use App\Core\Platform\Http\Controllers\ThemeController;
use Illuminate\Support\Facades\Route;
use App\Core\Platform\Http\Controllers\PlatformController;
use App\Core\Platform\Http\Controllers\MonitoringController;
use App\Core\Platform\Http\Controllers\SettingController;

Route::get('core/setting/{module}', [SettingController::class, 'moduleSettings'])
    ->can('moduleSettings', Platform::class)
    ->name('core.setting')
;

Route::post('core/setting/{module}', [SettingController::class, 'storeModuleSettings'])
    ->can('moduleSettings', Platform::class)
    ->name('core.setting.storeModuleSettings')
;

Route::middleware('is.god')
    ->prefix('platform/setting')
    ->name('platform.setting.')
    ->group(function () {
        Route::get('manage', [SettingController::class, 'management'])
            ->name('management');

        Route::post('store', [SettingController::class, 'store'])
            ->name('store');

        Route::post('export', [SettingController::class, 'export'])
            ->name('export');
        Route::post('import', [SettingController::class, 'import'])
            ->name('import');

        Route::post('flush', [SettingController::class, 'flush'])
            ->name('flush');
    });

Route::middleware('is.god')
    ->prefix('platform/theme')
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

        Route::post('{theme}/toggle-theme', [ThemeController::class, 'toggleActiveTheme'])
            ->can('toggleActiveTheme', 'theme')
            ->name('toggleActiveTheme');

        Route::post('{theme}/duplicate', [ThemeController::class, 'duplicate'])
            ->can('create', Theme::class)
            ->name('duplicate');

        Route::post('{theme}/delete', [ThemeController::class, 'delete'])
            ->can('delete', 'theme')
            ->name('delete');
    });

Route::middleware('is.god')
    ->prefix('platform/module')
    ->name('platform.module.')
    ->group(function () {

        Route::get('list', [PlatformController::class, 'list'])
            ->name('list');

        Route::get('{module}/edit', [PlatformController::class, 'edit'])
            ->name('edit');
        Route::post('{module}/update', [PlatformController::class, 'update'])
            ->name('update');

        Route::post('{module}/delete', [PlatformController::class, 'delete'])
            ->name('delete');
    });

Route::middleware('is.god')
    ->prefix('platform/monitoring')
    ->name('platform.monitoring.')
    ->group(function () {
        Route::get('manage', [MonitoringController::class, 'management'])->name('management');
    });

Route::middleware('is.god')
    ->get('platform/services/setting', [ServicesSettingController::class, 'list'])
    ->name('platform.services.setting');
