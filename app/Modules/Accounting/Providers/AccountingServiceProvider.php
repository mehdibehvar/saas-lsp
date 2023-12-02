<?php

namespace App\Modules\Accounting\Providers;

use App\Modules\Accounting\Commands\RegisterDocumentForPayments;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Factory;

class AccountingServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(module_path('Accounting', 'Database/Migrations'));

        $this->commands([
            RegisterDocumentForPayments::class
        ]);
    }

    public function register()
    {
        $this->app->register(AccountingRouteServiceProvider::class);
        $this->app->register(AccountingPoliciesServiceProvider::class);
        $this->app->register(AccountingEventServiceProvider::class);
    }
}
