<?php

declare(strict_types=1);

namespace App\Services\Switchers;

use App\Services\Switchers\Contracts\SwitcherService;
use App\Services\Switchers\Databases\SwitcherDatabaseServiceProvider;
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
