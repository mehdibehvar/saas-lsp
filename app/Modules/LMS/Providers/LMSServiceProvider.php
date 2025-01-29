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

namespace App\Modules\LMS\Providers;

use App\Core\Notify\Services\SmsCode\Listeners\SmsCodeReceivedHandler;
use App\Modules\LMS\Console\ImportAPA;
use App\Modules\LMS\Console\ImportAPAEnrollments;
use App\Modules\LMS\Console\ImportAPAPhones;
use App\Modules\LMS\Console\ImportElmsazCourses;
use App\Modules\LMS\Console\ImportElmsazEnrollsCommand;
use App\Modules\LMS\Console\ImportStudentsFromExcel;
use App\Modules\LMS\Enrollment\Listeners\EnrollLmsProductAfterReceivedSmsCode;
use App\Modules\LMS\Enrollment\Services\Stat\LMSStatService;
use App\Modules\LMS\Product\Commands\ProductItemSortCommand;
use App\Modules\LMS\Product\Commands\ProductItemUpdateDurationCommand;
use App\Providers\BaseServiceProvider as ServiceProvider;
use App\Services\Stats\StatService;

class LMSServiceProvider extends ServiceProvider
{
    protected $moduleName = 'LMS';

    protected $moduleNameLower = 'lms';

    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
        $this->app->register(LMSEventsServiceProvider::class);
    }

    public function boot(): void
    {
        $this->registerMigrations([
            module_path($this->moduleName, 'Product/Database/Migrations'),
            module_path($this->moduleName, 'Enrollment/Database/Migrations'),
            module_path($this->moduleName, 'Faculty/Database/Migrations'),
            module_path($this->moduleName, 'QC/Database/Migrations'),
        ]);

        $this->registerConfig([
            'product'    => module_path($this->moduleName, 'Product/Config/config.php'),
            'enrollment' => module_path($this->moduleName, 'Enrollment/Config/config.php'),
            'faculty'    => module_path($this->moduleName, 'Faculty/Config/config.php'),
            'qc'         => module_path($this->moduleName, 'QC/Config/config.php'),
        ]);

        $this->registerTranslations(
            module_path($this->moduleName, 'Resources/lang'),
            $this->moduleNameLower
        );

        $this->registerFactory();

        $this->commands([
            ProductItemSortCommand::class,
            ProductItemUpdateDurationCommand::class,
            ImportAPA::class,
            ImportAPAEnrollments::class,
            ImportAPAPhones::class,
            ImportElmsazCourses::class,
            ImportElmsazEnrollsCommand::class,
            ImportStudentsFromExcel::class,
        ]);

        $this->registerOneTimeOperations(module_path($this->moduleName, 'Product/OneTimeOperations'));

        SmsCodeReceivedHandler::addHandler(EnrollLmsProductAfterReceivedSmsCode::class, 3);

        StatService::addStatService(serviceClass: LMSStatService::class);
    }
}
