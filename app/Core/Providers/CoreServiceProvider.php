<?php

namespace App\Core\Providers;

use App\Core\Event\Commands\FetchEvents;
use App\Core\Providers\CorePoliciesServiceProvider;
use App\Core\General\Services\Notification\Notification;
use App\Core\General\Services\Notification\NotificationService;
use Illuminate\Support\ServiceProvider;

class CoreServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->registerConfigs();

        $this->app->register(CoreRouteServiceProvider::class);
        $this->app->register(CorePoliciesServiceProvider::class);
        $this->app->bind(Notification::class, function ($app) {
            return new NotificationService;
        });
    }

    public function boot()
    {
        $this->LoadMigrations();
        $this->commands(FetchEvents::class);
    }

    private function registerConfigs(): void
    {
        $configs = [
            'user' => 'User/Config/user.php',
            'attachment' => 'Attachment/Config/attachment.php',
            'entityCustomType' => 'EntityCustomType/Config/entity_custom_type.php',
            'platform' => 'Platform/Config/config.php',
        ];
        foreach ($configs as $name => $path) {
            $this->mergeConfigFrom(core_path($path), $name);
        }
    }

    private function LoadMigrations(): void
    {
        $migrations = [
            'Access/Database/Migrations',
            'ActionLog/Database/Migrations',
            'Attachment/Database/Migrations',
            'Comment/Database/Migrations',
            'EntityCustomType/Database/Migrations',
            'Mentor/Database/Migrations',
            'NotificationTemplate/Database/Migrations',
            'Persona/Database/Migrations',
            'Shortlink/Database/Migrations',
            'Term/Database/Migrations',
            'User/Database/Migrations',
            'WpImporter/Database/Migrations',
            'Platform/Database/Migrations',
            'Event/Database/Migrations',
        ];
        foreach ($migrations as $migration) {
            $this->loadMigrationsFrom(core_path($migration));
        }
    }
}
