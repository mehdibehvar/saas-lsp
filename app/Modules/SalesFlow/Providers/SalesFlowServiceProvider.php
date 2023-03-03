<?php

namespace App\Modules\SalesFlow\Providers;

use Illuminate\Support\ServiceProvider;

class SalesFlowServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'SalesFlow';

    protected string $moduleNameLower = 'salesflow';

    public function boot()
    {
        //$this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));
    }

    public function register()
    {
        $this->app->register(RouteServiceProvider::class);
    }

    protected function registerConfig()
    {
        $this->publishes([
            module_path($this->moduleName, 'Config/config.php') => config_path($this->moduleNameLower . '.php'),
        ], 'config');
        $this->mergeConfigFrom(
            module_path($this->moduleName, 'Config/config.php'), $this->moduleNameLower
        );
    }
}
