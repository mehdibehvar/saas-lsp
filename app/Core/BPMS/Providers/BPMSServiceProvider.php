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

namespace App\Core\BPMS\Providers;

use App\Core\BPMS\Commands\AbandonedTasksDispatcher;
use App\Core\BPMS\Commands\BacklogTasksDispatcher;
use App\Core\BPMS\Commands\DelayedTaskMonitoringCommand;
use App\Core\BPMS\Commands\FetchTaskUserId;
use App\Core\BPMS\Commands\FixCallConflictTasksCommand;
use App\Core\BPMS\Commands\RegisterTaskPaymentInfoCommand;
use App\Core\BPMS\Commands\WorkflowExportExcelDeleteCommand;
use App\Core\BPMS\Listeners\CreateTaskAfterReceivedSmsCode;
use App\Core\BPMS\View\BPMSSettingModule;
use App\Core\BPMS\View\DistributionHours;
use App\Core\Notify\Services\SmsCode\Listeners\SmsCodeReceivedHandler;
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
                DelayedTaskMonitoringCommand::class,
                WorkflowExportExcelDeleteCommand::class,
            ]
        );
        Blade::components(
            [
                'distribution-hours' => DistributionHours::class,
            ]
        );

        SettingModules::addModule('bpms', BPMSSettingModule::class);
        SmsCodeReceivedHandler::addHandler(CreateTaskAfterReceivedSmsCode::class, 2);
    }
}
