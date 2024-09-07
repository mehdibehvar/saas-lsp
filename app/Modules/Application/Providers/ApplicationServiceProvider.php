<?php

namespace App\Modules\Application\Providers;

use App\Modules\Accounting\Commands\RegisterDocumentForPayments;
use Illuminate\Support\ServiceProvider;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperationManager;

class ApplicationServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(module_path('Application', 'Database/Migrations'));
        OneTimeOperationManager::loadOperationsFrom(module_path('Application', 'OneTimeOperations'));
    }

    public function register()
    {
    }
}
