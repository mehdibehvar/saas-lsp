<?php

namespace App\Modules\Accounting\Providers;

use App\Modules\Accounting\Commands\RegisterDocumentForPayments;
use Illuminate\Support\ServiceProvider;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperationManager;

class AccountingServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(module_path('Accounting', 'Database/Migrations'));

        $this->commands([
            RegisterDocumentForPayments::class
        ]);

        OneTimeOperationManager::loadOperationsFrom(module_path('Accounting', 'OneTimeOperations'));
    }

    public function register()
    {
        $this->app->register(AccountingRouteServiceProvider::class);
        $this->app->register(AccountingPoliciesServiceProvider::class);
        $this->app->register(AccountingEventServiceProvider::class);
    }
}
