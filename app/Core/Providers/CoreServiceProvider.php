<?php

namespace App\Core\Providers;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Entities\SettingStore;
use App\Core\Platform\EntitiesMap\Commands\FetchEntitiesMap;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\Platform\Event\Commands\FetchEvents;
use App\Core\Notification\Channels\SmsChannel;
use App\Core\Notification\Providers\NotificationEventServiceProvider;
use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Quickbar\View\QuickbarLinks;
use App\Core\Platform\View\CurrentTheme;
use App\Core\Platform\View\ThemeChanger;
use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Observers\AnswerObserver;
use App\Core\Quiz\Observers\QuestionObserver;
use App\Core\Quiz\View\UserParticipateQuizForm;
use App\Core\User\Entities\User;
use App\Core\User\Observers\UserObserver;
use App\Modules\Gamification\Unit\Events\UnitAssignedToTheUser;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Notifications\ChannelManager;
use Illuminate\Notifications\Channels\DatabaseChannel;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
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
        $this->app->register(NotificationEventServiceProvider::class);
        $this->app->register(CoreEventServiceProvider::class);

        $this->app->singleton('setting', function () {
            return new SettingStore(Setting::allCached());
        });
    }

    public function boot()
    {
        $this->enforceMorphMap();
        $this->LoadMigrations();
        $this->commands([FetchEvents::class, FetchEntitiesMap::class]);
        User::observe(UserObserver::class);
        Answer::observe(AnswerObserver::class);
        Question::observe(QuestionObserver::class);
        Blade::component('current-theme', CurrentTheme::class);
        Blade::component('theme-changer', ThemeChanger::class);
        Blade::component('quickbar-links', QuickbarLinks::class);
        Blade::component('user-participate-quiz-form', UserParticipateQuizForm::class);
    }

    private function enforceMorphMap()
    {
        $map = Cache::remember('morph-map-relations', 60 * 60 * 24 * 365, function () {
            return EntitiesMap::query()->pluck('namespace', 'table_name')->toArray();
        });
        Relation::enforceMorphMap($map);
    }

    private function registerConfigs(): void
    {
        $configs = [
            'user' => 'User/Config/user.php',
            'attachment' => 'Attachment/Config/attachment.php',
            'superType' => 'SuperType/Config/super_type.php',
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
            'SuperType/Database/Migrations',
            'NotificationTemplate/Database/Migrations',
            'Persona/Database/Migrations',
            'Shortlink/Database/Migrations',
            'Term/Database/Migrations',
            'User/Database/Migrations',
            'WpImporter/Database/Migrations',
            'Platform/Database/Migrations',
            'Platform/Event/Database/Migrations',
            'Platform/EntitiesMap/Database/Migrations',
            'Platform/Icon/Database/Migrations',
            'Platform/Quickbar/Database/Migrations',
            'Notification/Database/Migrations',
            'Location/Database/Migrations',
            'Bank/Database/Migrations',
            'Attribute/Database/Migrations',
            'Quiz/Database/Migrations',
            'GalleryImage/Database/Migrations',
            'Bookmark/Database/Migrations',
            'BPMS/Shared/Database/Migrations',
            'RelatedEntity/Database/Migrations'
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

        Notification::resolved(static function (ChannelManager $service) {
            $service->extend('app', static fn($app) => $app->make(DatabaseChannel::class));
        });
    }
}
