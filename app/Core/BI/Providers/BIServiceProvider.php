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

namespace App\Core\BI\Providers;

use Illuminate\Support\ServiceProvider;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperationManager;

class BIServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Dashboard';

    protected string $moduleNameLower = 'dashboard';

    public function boot(): void
    {
        $this->loadMigrationsFrom(core_path('BI/Database/Migrations'));

        OneTimeOperationManager::loadOperationsFrom(core_path('BI/OneTimeOperations'));
    }

    public function register(): void
    {
        $this->app->register(BIRouteServiceProvider::class);
        $this->app->register(BIPoliciesServiceProvider::class);
        $this->app->register(BIEventServiceProvider::class);
    }
}
