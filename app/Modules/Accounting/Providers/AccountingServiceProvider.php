<?php

namespace App\Modules\Accounting\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Factory;

class AccountingServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(module_path('Accounting', 'Database/Migrations'));
    }

    public function register()
    {
        $this->app->register(AccountingRouteServiceProvider::class);
        $this->app->register(AccountingPoliciesServiceProvider::class);
        $this->app->register(AccountingEventServiceProvider::class);
    }
}
