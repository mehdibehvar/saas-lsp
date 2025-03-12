<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\Marketing\Providers;

use App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides;
use App\Modules\Marketing\BannerPosition\Observers\BannerPositionSlideObserver;
use Illuminate\Support\ServiceProvider;

class MarketingServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Marketing';

    protected string $moduleNameLower = 'marketing';

    public function boot(): void
    {
        $this->registerConfig();
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));
        $this->loadMigrations();

        BannerPositionSlides::observe(BannerPositionSlideObserver::class);
    }

    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
        $this->app->register(PoliciesServiceProvider::class);
        $this->app->register(EventServiceProvider::class);
    }

    protected function registerConfig(): void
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

    private function loadMigrations(): void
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
