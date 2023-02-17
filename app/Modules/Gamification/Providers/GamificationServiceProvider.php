<?php

namespace App\Modules\Gamification\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use App\Modules\Gamification\Shared\View\SectionRoleSelector;

class GamificationServiceProvider extends ServiceProvider
{
    protected $moduleName = 'Gamification';

    protected $moduleNameLower = 'gamification';

    public function boot()
    {
        Blade::component('section-role-selector', SectionRoleSelector::class);

        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));
    }

    public function register()
    {
        $this->app->register(GamificationRouteServiceProvider::class);
        $this->app->register(GamificationEventServiceProvider::class);
    }
}
