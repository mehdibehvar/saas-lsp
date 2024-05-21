<?php

declare(strict_types=1);

namespace App\Core\Switcher\Services\Databases;

use App\Core\Switcher\Services\Databases\Contracts\DatabaseSwitcherService;
use Illuminate\Support\ServiceProvider;

class SwitcherDatabaseServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DatabaseSwitcherService::class, DatabaseSwitcherManager::class);
    }

    public function boot(): void
    {

    }
}
