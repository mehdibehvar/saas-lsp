<?php

namespace App\Modules\Marketing\Providers;

use Illuminate\Support\ServiceProvider;

class MarketingServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Marketing';

    protected string $moduleNameLower = 'marketing';

    public function boot()
    {
        $this->registerConfig();
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));
        $this->loadMigrations();
    }

    public function register()
    {
        $this->app->register(RouteServiceProvider::class);
        $this->app->register(PoliciesServiceProvider::class);
        $this->app->register(EventServiceProvider::class);
    }

    protected function registerConfig()
    {
        $configs = [
            'product' => 'Banner/Config/config.php',
            'utmLog' => 'UtmLog/Config/utmLog.php',
        ];

        $this->publishes([
            module_path($this->moduleName, 'Config/config.php') => config_path($this->moduleNameLower . '.php'),
        ], 'config');

        foreach ($configs as $name => $path) {
            $this->mergeConfigFrom(
                module_path($this->moduleName, $path), $name
            );
        }
    }

    private function loadMigrations()
    {
        $migrations = [
            'PageEditor/Database/Migrations',
            'Banner/Database/Migrations',
            'PromotionPosition/Database/Migrations',
            'UtmLog/Database/Migrations',
        ];

        foreach ($migrations as $migration) {
            $this->loadMigrationsFrom(module_path($this->moduleName, $migration));
        }
    }
}
