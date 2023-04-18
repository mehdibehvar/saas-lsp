<?php

namespace App\Modules\Messenger\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modules\Messenger\Providers\MessengerRouteServiceProvider;
use App\Modules\Messenger\Providers\MessengerEventsServiceProvider;
use App\Modules\Messenger\Providers\MessengerBroadcastServiceProvider;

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
        $this->app->register(MessengerRouteServiceProvider::class);
        $this->app->register(MessengerEventsServiceProvider::class);
        $this->app->register(MessengerBroadcastServiceProvider::class);
    }
}
