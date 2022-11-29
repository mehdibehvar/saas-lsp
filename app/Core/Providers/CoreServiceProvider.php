<?php

namespace Core\Providers;

use App\Services\Notification\Notification;
use App\Services\Notification\NotificationService;
use Illuminate\Support\ServiceProvider;

class CoreServiceProvider extends ServiceProvider
{
    public function register()
    {
        $root = base_path('app/Core');
        $this->mergeConfigFrom("$root/Config/user.php", 'user');

        $this->app->register(CoreRouteServiceProvider::class);
        $this->app->bind(Notification::class, function ($app) {
            return new NotificationService();
        });
    }

    public function boot()
    {
        $root = base_path('app/Core');
        $this->loadMigrationsFrom("$root/Database/Migrations");
        $this->loadMigrationsFrom("$root/User/Database/Migrations");

    }
}
