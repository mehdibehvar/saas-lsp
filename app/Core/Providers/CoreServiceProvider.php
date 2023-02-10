<?php

namespace App\Core\Providers;

use App\Core\Providers\CorePoliciesServiceProvider;
use App\Services\Notification\Notification;
use App\Services\Notification\NotificationService;
use Illuminate\Support\ServiceProvider;

class CoreServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(core_path('Config/user.php'), 'user');
        $this->mergeConfigFrom(core_path('Config/attachment.php'), 'attachment');
        $this->mergeConfigFrom(core_path('Config/entity_custom_type.php'), 'entityCustomType');

        $this->app->register(CoreRouteServiceProvider::class);
        $this->app->register(CorePoliciesServiceProvider::class);
        $this->app->bind(Notification::class, function ($app) {
            return new NotificationService();
        });
    }

    public function boot()
    {
        $this->loadMigrationsFrom(core_path('Database/Migrations'));
    }
}
