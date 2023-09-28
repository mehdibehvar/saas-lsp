<?php

namespace App\Modules\Gamification\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use App\Modules\Gamification\Shared\View\SectionRoleSelector;

class GamificationServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Gamification';

    protected string $moduleNameLower = 'gamification';

    public function boot()
    {
        Blade::component('section-role-selector', SectionRoleSelector::class);

        $this->loadMigrationsFrom(module_path($this->moduleName, 'Unit/Database/Migrations'));
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Badge/Database/Migrations'));
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Gift/Database/Migrations'));
    }

    public function register()
    {
        $this->app->register(GamificationRouteServiceProvider::class);
        $this->app->register(GamificationEventServiceProvider::class);
        $this->app->register(GamificationPoliciesServiceProvider::class);
    }
}
