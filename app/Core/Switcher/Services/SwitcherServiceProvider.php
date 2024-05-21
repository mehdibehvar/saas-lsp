<?php

declare(strict_types=1);

namespace App\Core\Switcher\Services;

use App\Core\Switcher\Services\Contracts\SwitcherService;
use App\Core\Switcher\Services\Databases\SwitcherDatabaseServiceProvider;
use Illuminate\Support\ServiceProvider;

class SwitcherServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->register(SwitcherDatabaseServiceProvider::class);

        $this->app->bind(SwitcherService::class, SwitcherManager::class);
    }

    public function boot(): void
    {

    }
}
