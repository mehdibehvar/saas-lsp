<?php

namespace App\Modules\SalesFlow\Providers;

use Illuminate\Support\ServiceProvider;

class SalesFlowServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'SalesFlow';

    protected string $moduleNameLower = 'salesflow';

    public function boot()
    {
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Cart/Database/Migrations'));
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Payment/Database/Migrations'));

        $this->mergeConfigFrom(module_path($this->moduleName, 'Payment/Config/config.php'), 'payment');
    }

    public function register()
    {
        $this->app->register(SalesFlowRouteServiceProvider::class);
        $this->app->register(SalesFlowEventsServiceProvider::class);
        $this->app->register(SalesFlowPoliciesServiceProvider::class);
    }
}
