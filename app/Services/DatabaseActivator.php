<?php

namespace App\Services;

use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Services\PlatformService;
use Illuminate\Cache\CacheManager;
use Illuminate\Config\Repository as Config;
use Illuminate\Container\Container;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Nwidart\Modules\Contracts\ActivatorInterface;
use Nwidart\Modules\Module;

class DatabaseActivator implements ActivatorInterface
{
    /**
     * Laravel cache instance
     *
     * @var CacheManager
     */
    private $cache;

    /**
     * Laravel config instance
     *
     * @var Config
     */
    private $config;

    /**
     * @var string
     */
    private $cacheKey;

    /**
     * @var string
     */
    private $cacheLifetime;

    /**
     * @var array|null
     */
    private $moduleStatuses;

    public function __construct(Container $app)
    {
        $this->cache = $app['cache'];
        $this->config = $app['config'];
        $this->cacheKey = $this->config('cache-key');
        $this->cacheLifetime = $this->config('cache-lifetime');
        $this->moduleStatuses = null;
    }

    /**
     * @inheritDoc
     */
    public function reset(): void
    {
        Platform::query()->update(['is_active' => false]);
        $this->flushCache();
    }

    /**
     * @inheritDoc
     */
    public function enable(Module $module): void
    {
        $this->setActiveByName($module->getName(), true);
    }

    /**
     * @inheritDoc
     */
    public function disable(Module $module): void
    {
        $this->setActiveByName($module->getName(), false);
    }

    /**
     * @inheritDoc
     */
    public function hasStatus(Module $module, bool $status): bool
    {
        $statuses = $this->getModuleStatuses();
        if (isset($statuses[$module->getName()]) && $statuses[$module->getName()]){
            Log::info($module->getName());
        }
        return isset($statuses[$module->getName()]) && $statuses[$module->getName()] === $status;
    }

    /**
     * @inheritDoc
     */
    public function setActive(Module $module, bool $active): void
    {
        $this->setActiveByName($module->getName(), $active);
    }

    /**
     * @inheritDoc
     */
    public function setActiveByName(string $name, bool $status): void
    {
        Platform::updateOrCreate(
            ['name_en' => $name],
            ['is_active' => $status]
        );

        $this->flushCache();
    }

    /**
     * @inheritDoc
     */
    public function delete(Module $module): void
    {
        Platform::where('name_en', $module->getName())->delete();
        $this->flushCache();
    }

    /**
     * Reads a config parameter under the 'activators.file' key
     *
     * @param  string $key
     * @param  $default
     * @return mixed
     */
    private function config(string $key, $default = null)
    {
        return $this->config->get('modules.activators.file.' . $key, $default);
    }

    /**
     * Flushes the modules activation statuses cache
     */
    private function flushCache(): void
    {
        $this->cache->store($this->config->get('modules.cache.driver'))->forget($this->cacheKey);
    }

    /**
     * Get all module statuses from the database with caching
     *
     * @return array
     */
    private function getModuleStatuses(): array
    {
        if ($this->moduleStatuses === null) {
            $this->moduleStatuses = $this->cache->remember($this->cacheKey, $this->cacheLifetime, function () {
                $platforms = resolve(PlatformService::class)
                    ->getModules()
                    ->keyBy('name_en');
                return $platforms->map(function ($platform) {
                    return (bool)$platform->is_active;
                })->toArray();
            });
        }

        return $this->moduleStatuses;
    }
}
