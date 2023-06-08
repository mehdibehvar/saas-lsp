<?php

namespace App\Modules\Dashboard\Providers;

use App\Modules\Dashboard\View\WidgetList;
use App\Modules\Dashboard\View\WidgetManager;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class DashboardServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Dashboard';

    protected string $moduleNameLower = 'dashboard';

    public function boot()
    {
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));
        Blade::component('widget-manager', WidgetManager::class);
        Blade::component('widget-list', WidgetList::class);
    }

    public function register()
    {
        $this->app->register(RouteServiceProvider::class);
    }
}
