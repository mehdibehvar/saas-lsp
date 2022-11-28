<?php

namespace Core\Providers;

use Core\User\Providers\UserServiceProvider;
use Illuminate\Support\ServiceProvider;

class CoreServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->register(UserServiceProvider::class);
        $this->app->register(CoreRouteServiceProvider::class);
    }

    public function boot()
    {
        $root = base_path('core');
        $this->loadMigrationsFrom("$root/Database/Migrations");
    }
}
