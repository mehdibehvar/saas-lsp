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

namespace App\Modules\Support\Providers;

use App\Core\Platform\View\SettingModules;
use App\Modules\Support\Command\CloseOldTopicsCommand;
use App\Modules\Support\Command\SetCommunityIdForTopicsCommand;
use App\Modules\Support\View\SupportSettingModule;
use Illuminate\Support\ServiceProvider;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperationManager;

class SupportServiceProvider extends ServiceProvider
{
    /**
     * @var string
     */
    protected $moduleName = 'Support';

    /**
     * @var string
     */
    protected $moduleNameLower = 'support';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        $this->registerTranslations();
        $this->registerConfig();
        // $this->registerViews();
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));

        $this->commands(
            CloseOldTopicsCommand::class,
            SetCommunityIdForTopicsCommand::class,
        );

        OneTimeOperationManager::loadOperationsFrom(module_path($this->moduleName, 'OneTimeOperations'));
        SettingModules::addModule('support', SupportSettingModule::class);
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
        $this->app->register(SupportPoliciesServiceProvider::class);
        $this->app->register(SupportEventServiceProvider::class);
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
        $this->publishes([
            module_path($this->moduleName, 'Config/config.php') => config_path($this->moduleNameLower . '.php'),
        ], 'config');
        $this->mergeConfigFrom(
            module_path($this->moduleName, 'Config/config.php'),
            $this->moduleNameLower
        );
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
