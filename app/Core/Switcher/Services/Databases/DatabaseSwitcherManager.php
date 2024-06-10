<?php

namespace App\Core\Switcher\Services\Databases;

use App\Core\Switcher\Services\Databases\Contracts\DatabaseSwitcherService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class DatabaseSwitcherManager implements DatabaseSwitcherService
{
    public function getActiveDatabase(): ?string
    {
        return Cache::get('switcher.active_database');
    }

    public function applyActiveDatabase(): void
    {
        $activeDatabase = $this->getActiveDatabase();
        $configs = $this->getConfigs();
        if (!$activeDatabase || !$configs || !isset($configs[$activeDatabase])) {
            $this->clearActiveDatabase();
            return;
        }

        $this->setConfigs($configs, $activeDatabase);
    }

    public function changeActiveDatabase(?string $databaseSlug): void
    {
        if (!$databaseSlug) {
            $this->clearActiveDatabase();
            return;
        }

        $configs = $this->getConfigs();

        $this->validateDatabaseConnection($configs, $databaseSlug);
        $this->initDatabase();
        $this->rememberActiveDatabase($databaseSlug);
    }

    public function clearActiveDatabase(): void
    {
        Cache::forget('switcher.active_database');
    }

    public function getDatabaseList(): array
    {
        $configs = $this->getConfigs();
        if (!$configs) {
            return [];
        }

        $activeDatabase = $this->getActiveDatabase();
        return collect($configs)->map(function ($config, $slug) use ($activeDatabase) {
            return [
                'slug' => $slug,
                'label' => $config['label'] ?? $slug,
                'active' => $slug === $activeDatabase,
            ];
        })->sortBy('label')->values()->all();
    }

    private function getConfigs(): ?array
    {
        try {
            $file = base_path(config('switcher.databases.config_file'));
            return is_file($file) && file_exists($file) && is_readable($file) ? include $file : null;
        } catch (\Throwable $e) {
//            logger()->error('Error reading database configs', ['error' => $e->getMessage()]);
            return null;
        }
    }

    private function rememberActiveDatabase(string $databaseSlug): void
    {
        $this->clearActiveDatabase();
        Cache::rememberForever('switcher.active_database', function () use ($databaseSlug) {
            return $databaseSlug;
        });
    }

    private function initDatabase(): void
    {
        Artisan::call('migrate');
        Artisan::call('db:seed', ['--class' => 'ProductionSeeder']);
        Artisan::call('fetch:events');
        Artisan::call('fetch:entitiesMap');
    }

    private function validateDatabaseConnection(array $configs, string $databaseSlug): void
    {
        if (!$configs || !isset($configs[$databaseSlug])) {
            throw new \InvalidArgumentException("دیتابیس با کانفیگ {$databaseSlug} یافت نشد. لطفا اطمینان حاصل کنید که کانفیگ دیتابیس مورد نظر را ایجاد کرده اید.");
        }

        $this->setConfigs($configs, $databaseSlug);

        try {
            \DB::connection()->getPdo();
        } catch (\Exception $e) {
            config(['database.default' => 'mysql']);
            throw new \InvalidArgumentException("دیتابیس با کانفیگ {$databaseSlug} در دسترس نمیباشد. لطفا اطمینان حاصل کنید که دیتابیس را ایجاد کرده اید. اگر دیتابیس ایجاد شده است، لطفا اطمینان حاصل کنید که اطلاعات اتصال به دیتابیس صحیح است.");
        }
    }

    private function setConfigs(array $configs, string $databaseSlug): void
    {
        config(['database.connections.custom' => $configs[$databaseSlug]['core']]);
        if (isset($configs[$databaseSlug]['telescope'])) {
            config(['database.connections.telescope' => $configs[$databaseSlug]['telescope']]);
        }
        config(['database.default' => 'custom']);
    }
}
