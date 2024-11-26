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
use App\Modules\LMS\Console\ImportStudentsFromExcel;
use App\Modules\LMS\Enrollment\Listeners\EnrollLmsProductAfterReceivedSmsCode;
use App\Modules\LMS\Product\Commands\ProductItemSortCommand;
use App\Modules\LMS\Product\Commands\ProductItemUpdateDurationCommand;
use Illuminate\Support\ServiceProvider;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperationManager;

class LMSServiceProvider extends ServiceProvider
{
    /**
     * @var string
     */
    protected $moduleName = 'LMS';

    /**
     * @var string
     */
    protected $moduleNameLower = 'lms';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        $this->registerTranslations();
        $this->registerConfig();
        //        $this->registerViews();
        $this->loadMigrations();

        $this->commands([
            ProductItemSortCommand::class,
            ProductItemUpdateDurationCommand::class,
            ImportAPA::class,
            ImportAPAEnrollments::class,
            ImportAPAPhones::class,
            ImportStudentsFromExcel::class,
        ]);

        OneTimeOperationManager::loadOperationsFrom(module_path($this->moduleName, 'Product/OneTimeOperations'));
        SmsCodeReceivedHandler::addHandler(EnrollLmsProductAfterReceivedSmsCode::class, 3);
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
        $this->app->register(LMSEventsServiceProvider::class);
    }

    /**
     * Register themes.
     */
    public function registerViews(): void
    {
        $viewPath = resource_path('themes/modules/' . $this->moduleNameLower);

        $sourcePath = module_path($this->moduleName, 'Resources/themes');

        $this->publishes([
            $sourcePath => $viewPath,
        ], ['themes', $this->moduleNameLower . '-module-themes']);

        $this->loadViewsFrom(array_merge($this->getPublishableViewPaths(), [$sourcePath]), $this->moduleNameLower);
    }

    /**
     * Register translations.
     */
    public function registerTranslations(): void
    {
        $langPath = resource_path('lang/modules/' . $this->moduleNameLower);

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, $this->moduleNameLower);
            $this->loadJsonTranslationsFrom($langPath, $this->moduleNameLower);
        } else {
            $this->loadTranslationsFrom(module_path($this->moduleName, 'Resources/lang'), $this->moduleNameLower);
            $this->loadJsonTranslationsFrom(module_path($this->moduleName, 'Resources/lang'), $this->moduleNameLower);
        }
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [];
    }

    /**
     * Register config.
     */
    protected function registerConfig(): void
    {
        $configs = [
            'product'    => 'Product/Config/config.php',
            'enrollment' => 'Enrollment/Config/config.php',
            'faculty'    => 'Faculty/Config/config.php',
            'qc'         => 'QC/Config/config.php',
        ];

        $this->publishes([
            module_path($this->moduleName, 'Config/config.php') => config_path($this->moduleNameLower . '.php'),
        ], 'config');

        foreach ($configs as $name => $path) {
            $this->mergeConfigFrom(
                module_path($this->moduleName, $path),
                $name
            );
        }
    }

    private function loadMigrations(): void
    {
        $migrations = [
            'Product/Database/Migrations',
            'Enrollment/Database/Migrations',
            'Faculty/Database/Migrations',
            'QC/Database/Migrations',
        ];

        foreach ($migrations as $migration) {
            $this->loadMigrationsFrom(module_path($this->moduleName, $migration));
        }
    }

    private function getPublishableViewPaths(): array
    {
        $paths = [];
        foreach (\Config::get('view.paths') as $path) {
            if (is_dir($path . '/modules/' . $this->moduleNameLower)) {
                $paths[] = $path . '/modules/' . $this->moduleNameLower;
            }
        }

        return $paths;
    }
}
