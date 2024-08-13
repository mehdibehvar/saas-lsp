<?php

namespace App\Core\BPMS\Providers;

use App\Core\BPMS\Commands\AbandonedTasksDispatcher;
use App\Core\BPMS\Commands\BacklogTasksDispatcher;
use App\Core\BPMS\Commands\FetchTaskUserId;
use App\Core\BPMS\Commands\FixCallConflictTasksCommand;
use App\Core\BPMS\Commands\RegisterTaskPaymentInfoCommand;
use App\Core\BPMS\View\BPMSSettingModule;
use App\Core\BPMS\View\DistributionHours;
use App\Core\Platform\View\SettingModules;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class BPMSServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->register(EventServiceProvider::class);
        $this->mergeConfigFrom(core_path('BPMS/Config/workflow.php'), 'workflow');
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(core_path('BPMS/Database/Migrations'));
        $this->loadTranslationsFrom(core_path('BPMS/Resources/lang/'), 'bpms');
        $this->commands(
            [
                FixCallConflictTasksCommand::class,
                FetchTaskUserId::class,
                BacklogTasksDispatcher::class,
                AbandonedTasksDispatcher::class,
                RegisterTaskPaymentInfoCommand::class,
            ]
        );
        Blade::components(
            [
                DistributionHours::class,
            ]
        );

        SettingModules::addModule('bpms', BPMSSettingModule::class);
    }
}
