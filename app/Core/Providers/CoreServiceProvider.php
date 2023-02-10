<?php

namespace App\Core\Providers;

use App\Core\Providers\CorePoliciesServiceProvider;
use App\Core\General\Services\Notification\Notification;
use App\Core\General\Services\Notification\NotificationService;
use Illuminate\Support\ServiceProvider;

class CoreServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(core_path('User/Config/user.php'), 'user');
        $this->mergeConfigFrom(core_path('Attachment/Config/attachment.php'), 'attachment');
        $this->mergeConfigFrom(core_path('EntityCustomTypes/Config/entity_custom_type.php'), 'entityCustomType');

        $this->app->register(CoreRouteServiceProvider::class);
        $this->app->register(CorePoliciesServiceProvider::class);
        $this->app->bind(Notification::class, function ($app) {
            return new NotificationService();
        });
    }

    public function boot()
    {
        $this->loadMigrationsFrom(core_path('Access/Database/Migrations'));
        $this->loadMigrationsFrom(core_path('ActionLog/Database/Migrations'));
        $this->loadMigrationsFrom(core_path('Attachment/Database/Migrations'));
        $this->loadMigrationsFrom(core_path('Comment/Database/Migrations'));
        $this->loadMigrationsFrom(core_path('EntityCustomTypes/Database/Migrations'));
        $this->loadMigrationsFrom(core_path('Mentor/Database/Migrations'));
        $this->loadMigrationsFrom(core_path('NotificationTemplate/Database/Migrations'));
        $this->loadMigrationsFrom(core_path('Persona/Database/Migrations'));
        $this->loadMigrationsFrom(core_path('Shortlink/Database/Migrations'));
        $this->loadMigrationsFrom(core_path('Term/Database/Migrations'));
        $this->loadMigrationsFrom(core_path('User/Database/Migrations'));
        $this->loadMigrationsFrom(core_path('WpImporter/Database/Migrations'));
    }
}
