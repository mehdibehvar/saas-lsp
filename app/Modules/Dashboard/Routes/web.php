<?php

use App\Modules\Dashboard\Entities\Widget;
use App\Modules\Dashboard\Http\Controllers\DashboardController;
use App\Modules\Dashboard\Http\Controllers\WidgetController;
use Illuminate\Support\Facades\Route;

Route::prefix('dashboard')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::view('subscriber', 'modules.dashboard.subscriber')
            ->name('dashboard.subscriber');

        Route::view('marketing_manager', 'modules.dashboard.marketing-manager')
            ->name('dashboard.marketing.manager');

        Route::view('administrator', 'modules.dashboard.administrator')
            ->name('dashboard.administrator');

        Route::view('teacher', 'modules.dashboard.teacher')
            ->name('dashboard.teacher');

        Route::view('mentor', 'modules.dashboard.mentor')
            ->name('dashboard.mentor');

        Route::post('widget/manage', [WidgetController::class, 'manage'])
            ->can('manage', Widget::class)
            ->name('dashboard.widget.manage');
    });

Route::redirect('/', '/dashboard')
    ->name('index');
