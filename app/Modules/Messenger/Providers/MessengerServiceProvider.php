<?php

namespace App\Modules\Messenger\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Factory;

class MessengerServiceProvider extends ServiceProvider
{
    /**
     * @var string $moduleName
     */
    protected $moduleName = 'Messenger';

    /**
     * @var string $moduleNameLower
     */
    protected $moduleNameLower = 'messenger';

    /**
     * Boot the application events.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Conversation/Database/Migrations'));
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Message/Database/Migrations'));
        $this->loadMigrationsFrom(module_path($this->moduleName, 'React/Database/Migrations'));
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Report/Database/Migrations'));
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->app->register(RouteServiceProvider::class);
    }
}
