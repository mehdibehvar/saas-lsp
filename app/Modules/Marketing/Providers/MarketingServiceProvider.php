<?php

declare(strict_types=1);

namespace App\Modules\Marketing\Providers;

use App\Modules\Marketing\BannerPosition\View\Composers\BannerPositionSlidesViewComposer;
use Illuminate\Support\Facades\View;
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

        View::composer(
            'modules.marketing.banner-position.slides.list',
            BannerPositionSlidesViewComposer::class
        );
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
            'utmLog' => 'UtmLog/Config/utmLog.php',
        ];

        foreach ($configs as $name => $path) {
            $this->mergeConfigFrom(
                module_path($this->moduleName, $path),
                $name
            );
        }
    }

    private function loadMigrations()
    {
        $migrations = [
            'PageEditor/Database/Migrations',
            'Banner/Database/Migrations',
            'BannerPosition/Database/Migrations',
            'UtmLog/Database/Migrations',
            'Campaign/Database/Migrations',
        ];

        foreach ($migrations as $migration) {
            $this->loadMigrationsFrom(module_path($this->moduleName, $migration));
        }
    }
}
