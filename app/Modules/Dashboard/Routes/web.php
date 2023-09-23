<?php

use App\Modules\Dashboard\Entities\Widget;
use App\Modules\Dashboard\Http\Controllers\DashboardController;
use App\Modules\Dashboard\Http\Controllers\WidgetController;
use Illuminate\Support\Facades\Route;

Route::prefix('dashboard')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::post('widget/manage', [WidgetController::class, 'manage'])
            ->can('manage', Widget::class)
            ->name('dashboard.widget.manage');
    });

Route::redirect('/', '/dashboard');
