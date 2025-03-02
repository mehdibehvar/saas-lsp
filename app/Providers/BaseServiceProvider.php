<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\ServiceProvider;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperationManager;

class BaseServiceProvider extends ServiceProvider
{
    protected function registerMigrations(string|array $paths): void
    {
        if (empty($paths)) {
            return;
        }

        if (is_string($paths)) {
            $paths = [$paths];
        }

        foreach ($paths as $path) {
            if (! is_dir($path)) {
                continue;
            }
            $this->loadMigrationsFrom($path);
        }
    }

    protected function registerTranslations(array $resources): void
    {
        foreach ($resources as $module => $langPath) {
            if (! is_dir($langPath)) {
                return;
            }

            $this->loadTranslationsFrom($langPath, $module);
            $this->loadJsonTranslationsFrom($langPath);
        }
    }

    protected function registerConfig(string|array $paths): void
    {
        if (empty($paths)) {
            return;
        }

        if (is_string($paths)) {
            $paths = [$paths];
        }

        foreach ($paths as $module => $path) {
            if (! file_exists($path)) {
                continue;
            }
            $this->publishes([
                $path => config_path($module.'.php'),
            ], 'config');

            $this->mergeConfigFrom(
                $path,
                $module
            );
        }
    }

    protected function registerFactory(): void
    {
        Factory::guessFactoryNamesUsing(function (string $modelName) {
            $moduleFolder = str($modelName)->explode('\\')->get(1);
            if (in_array($moduleFolder, ['Core', 'Modules'])) {
                return str($modelName)
                    ->replace('Entities', 'Database\Factories')
                    ->append('Factory')
                    ->value();
            }
        });
    }

    protected function registerViews(string $viewPath, string $sourcePath, string $moduleNameLower): void
    {
        $this->publishes([
            $sourcePath => $viewPath,
        ], ['themes', $moduleNameLower.'-module-themes']);

        $this->loadViewsFrom(array_merge($this->getPublishableViewPaths($moduleNameLower), [$sourcePath]), $moduleNameLower);
    }

    private function getPublishableViewPaths(string $moduleName): array
    {
        $paths = [];
        foreach (\Config::get('view.paths') as $path) {
            if (is_dir($path.'/modules/'.$moduleName)) {
                $paths[] = $path.'/modules/'.$moduleName;
            }
        }

        return $paths;
    }

    protected function registerOneTimeOperations(string|array $paths): void
    {
        if (empty($paths)) {
            return;
        }

        if (is_string($paths)) {
            $paths = [$paths];
        }

        foreach ($paths as $path) {
            if (! is_dir($path)) {
                continue;
            }
            OneTimeOperationManager::loadOperationsFrom($path);
        }
    }
}