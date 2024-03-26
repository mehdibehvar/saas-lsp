<?php

declare(strict_types=1);

namespace App\Services\Switchers\Databases;

use App\Services\Switchers\Databases\Contracts\DatabaseSwitcherService;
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
