<?php

use App\Modules\Dashboard\Entities\Dashboard;
use App\Modules\Dashboard\Entities\Widget;
use App\Modules\Dashboard\Http\Controllers\DashboardController;
use App\Modules\Dashboard\Http\Controllers\DashboardManagerController;
use Illuminate\Support\Facades\Route;

Route::prefix('dashboard')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'customBuilt'])
            ->name('dashboard');

        Route::get('{dashboard:slug}', [DashboardController::class, 'dedicated'])
            ->can('screen', 'dashboard')
            ->name('dashboard.screen');

        Route::post('widget/manage', [DashboardController::class, 'widgetManager'])
            ->can('manage', Widget::class)
            ->name('dashboard.widget.manage');
    });

Route::prefix('dashboard/manager')
    ->name('dashboard.manager.')
    ->group(function () {
        Route::get('list', [DashboardManagerController::class, 'list'])
            ->can('viewAny', Dashboard::class)
            ->name('list');

        Route::get('add', [DashboardManagerController::class, 'add'])
            ->can('create', Dashboard::class)
            ->name('add');

        Route::post('add', [DashboardManagerController::class, 'createOrUpdate'])
            ->can('create', Dashboard::class)
            ->name('store');

        Route::get('{dashboard}/edit', [DashboardManagerController::class, 'edit'])
            ->can('update', 'dashboard')
            ->name('edit');

        Route::post('{dashboard}/edit', [DashboardManagerController::class, 'createOrUpdate'])
            ->can('update', 'dashboard')
            ->name('update');

        Route::post('{dashboard}/delete', [DashboardManagerController::class, 'delete'])
            ->can('delete', 'dashboard')
            ->name('delete');
    });

Route::redirect('/', '/dashboard');
