<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Providers;

use App\Core\AutoAction\Providers\AutoActionEventServiceProvider;
use App\Core\AutoAction\Providers\AutoActionPoliciesServiceProvider;
use App\Core\BI\Providers\BIServiceProvider;
use App\Core\BPMS\Commands\AbandonedTasksDispatcher;
use App\Core\BPMS\Commands\BacklogTasksDispatcher;
use App\Core\BPMS\Commands\FetchTaskUserId;
use App\Core\BPMS\Commands\RegisterTaskPaymentInfoCommand;
use App\Core\BPMS\Commands\FixCallConflictTasksCommand;
use App\Core\BPMS\View\BPMSSettingModule;
use App\Core\General\Commands\ClientCacheCleanerCommand;
use App\Core\General\Commands\Module\V3GeneratorCommand;
use App\Core\General\Commands\Module\V3MakeCommand;
use App\Core\General\Utilities\CustomRequestValidator;
use App\Core\Language\Providers\LanguageServiceProvider;
use App\Core\Media\Providers\MediaServiceProvider;
use App\Core\Notify\Channels\KavenegarChannel;
use App\Core\Notify\Providers\NotifyServiceProvider;
use App\Core\Notify\Services\Notification\Commands\SmsCode\CheckSmsCodeNotification;
use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Entities\SettingStore;
use App\Core\Platform\EntitiesMap\Commands\FetchEntitiesMap;
use App\Core\Platform\EntitiesMap\Commands\UpdateEntityTypeColumns;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\Platform\Event\Commands\FetchEvents;
use App\Core\Platform\Quickbar\View\QuickbarLinks;
use App\Core\Platform\View\CurrentTheme;
use App\Core\Platform\View\SettingModules;
use App\Core\Platform\View\ThemeChanger;
use App\Core\Quiz\View\UserParticipateQuizForm;
use App\Core\ShortLink\Console\UpdateHookDownloadFileShortLink;
use App\Core\ShortLink\Console\UpdateShortLink;
use App\Core\User\Services\UserRichCollector;
use App\Core\User\Services\UserSlugService;
use App\Modules\CMS\Services\HookFileHashMakerService;
use App\Modules\LMS\Product\Services\UserProductService;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Notifications\ChannelManager;
use Illuminate\Notifications\Channels\DatabaseChannel;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\ServiceProvider;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperationManager;

class CoreServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->registerConfigs();
        $this->registerChannels();

        $this->app->register(CoreRouteServiceProvider::class);
        $this->app->register(MediaServiceProvider::class);
        $this->app->register(CorePoliciesServiceProvider::class);
        $this->app->register(NotifyServiceProvider::class);
        $this->app->register(CoreEventServiceProvider::class);
        $this->app->register(AutoActionEventServiceProvider::class);
        $this->app->register(AutoActionPoliciesServiceProvider::class);
        $this->app->register(BIServiceProvider::class);
        $this->app->register(LanguageServiceProvider::class);

        $this->app->singleton('setting', static function () {
            return new SettingStore(Setting::allCached());
        });

        $this->app->singleton(UserSlugService::class, static function () {
            return new UserSlugService();
        });

        $this->app->singleton(UserRichCollector::class, static function () {
            return new UserRichCollector();
        });

        $this->app->singleton(UserProductService::class, static function () {
            return new UserProductService();
        });

        $this->app->singleton(HookFileHashMakerService::class, static function () {
            return new HookFileHashMakerService();
        });
    }

    public function boot(): void
    {
        $this->enforceMorphMap();
        $this->loadMigrations();
        $this->registerTranslations();
        $this->registerCustomValidations();
        $this->commands([
            FetchEvents::class,
            FetchEntitiesMap::class,
            UpdateEntityTypeColumns::class,
            RegisterTaskPaymentInfoCommand::class,
            AbandonedTasksDispatcher::class,
            BacklogTasksDispatcher::class,
            FetchTaskUserId::class,
            V3MakeCommand::class,
            V3GeneratorCommand::class,
            UpdateShortLink::class,
            UpdateHookDownloadFileShortLink::class,
            CheckSmsCodeNotification::class,
            ClientCacheCleanerCommand::class,
            FixCallConflictTasksCommand::class,
        ]);
        Blade::components([
            'current-theme'              => CurrentTheme::class,
            'theme-changer'              => ThemeChanger::class,
            'quickbar-links'             => QuickbarLinks::class,
            'user-participate-quiz-form' => UserParticipateQuizForm::class,
            'setting-modules'            => SettingModules::class,
        ]);

        OneTimeOperationManager::loadOperationsFrom(core_path('Access/OneTimeOperations'));

        SettingModules::addModule('bpms', BPMSSettingModule::class);
    }

    private function enforceMorphMap(): void
    {
        Relation::enforceMorphMap(EntitiesMap::getMap());
    }

    private function registerConfigs(): void
    {
        $configs = [
            'user'       => 'User/Config/user.php',
            'attachment' => 'Attachment/Config/attachment.php',
            'superType'  => 'SuperType/Config/super_type.php',
            'platform'   => 'Platform/Config/config.php',
            'autoAction' => 'AutoAction/Config/autoAction.php',
            'shortLink'  => 'ShortLink/Config/shortLink.php',
            'workflow'   => 'BPMS/Config/workflow.php',
            'streaming'  => 'General/Services/VideoStream/Config/streaming.php',
        ];
        foreach ($configs as $name => $path) {
            $this->mergeConfigFrom(core_path($path), $name);
        }
    }

    private function loadMigrations(): void
    {
        $migrations = [
            'Access/Database/Migrations',
            'ActionLog/Database/Migrations',
            'Attachment/Database/Migrations',
            'Authentication/Database/Migrations',
            'Comment/Database/Migrations',
            'SuperType/Database/Migrations',
            'Persona/Database/Migrations',
            'ShortLink/Database/Migrations',
            'Term/Database/Migrations',
            'User/Database/Migrations',
            'WpImporter/Database/Migrations',
            'Platform/Database/Migrations',
            'Platform/Event/Database/Migrations',
            'Platform/EntitiesMap/Database/Migrations',
            'Platform/Icon/Database/Migrations',
            'Platform/Quickbar/Database/Migrations',
            'Notify/Database/Migrations',
            'Announcement/Database/Migrations',
            'Location/Database/Migrations',
            'Bank/Database/Migrations',
            'Attribute/Database/Migrations',
            'Quiz/Database/Migrations',
            'GalleryImage/Database/Migrations',
            'Bookmark/Database/Migrations',
            'RelatedEntity/Database/Migrations',
            'BPMS/Database/Migrations',
            'AutoAction/Database/Migrations',
            'CustomStatus/Database/Migrations',
            'Brand/Database/Migrations',
        ];
        foreach ($migrations as $migration) {
            $this->loadMigrationsFrom(core_path($migration));
        }
    }

    private function registerChannels(): void
    {
        Notification::resolved(static function (ChannelManager $service): void {
            $service->extend('sms', static fn ($app) => $app->make(KavenegarChannel::class));
        });

        Notification::resolved(static function (ChannelManager $service): void {
            $service->extend('app', static fn ($app) => $app->make(DatabaseChannel::class));
        });
    }

    private function registerTranslations(): void
    {
        $translations = [
            'location' => 'Location/Resources/lang/',
            'bpms'     => 'BPMS/Resources/lang/',
            'user'     => 'User/Resources/lang/',
        ];
        foreach ($translations as $name => $path) {
            $this->loadTranslationsFrom(core_path($path), $name);
        }
    }

    private function registerCustomValidations(): void
    {
        CustomRequestValidator::registerMobileValidation();
        CustomRequestValidator::registerFullNameValidation();
    }
}
