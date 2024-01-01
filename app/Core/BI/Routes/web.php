<?php

use App\Core\BI\Entities\Dashboard;
use App\Core\BI\Http\Controllers\DashboardController;
use App\Core\BI\Http\Controllers\DashboardManagerController;
use Illuminate\Support\Facades\Route;

Route::prefix('dashboard')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'redirectToDefault'])
            ->name('dashboard');

        Route::get('{dashboard:slug}', [DashboardController::class, 'screen'])
            ->can('screen', 'dashboard')
            ->name('dashboard.screen');

        Route::get('pin/{dashboard:slug}', [DashboardController::class, 'pin'])
            ->can('pin', 'dashboard')
            ->name('dashboard.pin');

        Route::get('{dashboard:slug}/{widget:slug}/data/{method?}', [DashboardController::class, 'widget'])
            ->can('widget', 'dashboard')
            ->name('dashboard.widget');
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

Route::redirect('/', '/dashboard')
    ->name('redirect.dashboard');
