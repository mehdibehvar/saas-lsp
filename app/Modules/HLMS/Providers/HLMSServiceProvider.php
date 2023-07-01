<?php

namespace App\Modules\HLMS\Providers;

use Illuminate\Support\ServiceProvider;

class HLMSServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'HLMS';

    protected string $moduleNameLower = 'hlms';

    public function boot()
    {
        $this->registerConfig();
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));
    }

    public function register()
    {
        $this->app->register(RouteServiceProvider::class);
        $this->app->register(PoliciesServiceProvider::class);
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
