<?php

namespace App\Core\Providers;

use App\Core\Event\Commands\FetchEvents;
use App\Core\Notification\Channels\SmsChannel;
use Illuminate\Notifications\ChannelManager;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\ServiceProvider;

class CoreServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->registerConfigs();
        $this->registerChannels();

        $this->app->register(CoreRouteServiceProvider::class);
        $this->app->register(CorePoliciesServiceProvider::class);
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
            'notification' => 'Notification/Config/notification.php',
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
            'Notification/Database/Migrations',
        ];
        foreach ($migrations as $migration) {
            $this->loadMigrationsFrom(core_path($migration));
        }
    }

    private function registerChannels(): void
    {
        Notification::resolved(static function (ChannelManager $service) {
            $service->extend('sms', static fn($app) => $app->make(SmsChannel::class));
        });
    }
}
