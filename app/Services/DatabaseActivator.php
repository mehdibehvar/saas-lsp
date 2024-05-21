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

namespace App\Services;

use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Services\PlatformService;
use Illuminate\Cache\CacheManager;
use Illuminate\Config\Repository as Config;
use Illuminate\Container\Container;
use Nwidart\Modules\Contracts\ActivatorInterface;
use Nwidart\Modules\Module;

class DatabaseActivator implements ActivatorInterface
{
    private CacheManager $cache;

    private Config $config;

    private string $cacheKey;

    private int $cacheLifetime;

    private ?array $moduleStatuses;

    public function __construct(Container $app)
    {
        $this->cache          = $app['cache'];
        $this->config         = $app['config'];
        $this->cacheKey       = $this->config('cache-key');
        $this->cacheLifetime  = $this->config('cache-lifetime');
        $this->moduleStatuses = null;
    }

    public function reset(): void
    {
        Platform::query()
            ->update([
                'is_active' => false,
            ])
        ;
        $this->flushCache();
    }

    public function enable(Module $module): void
    {
        $this->setActiveByName($module->getName(), true);
    }

    public function disable(Module $module): void
    {
        $this->setActiveByName($module->getName(), false);
    }

    public function hasStatus(Module $module, bool $status): bool
    {
        $statuses = $this->getModuleStatuses();

        return isset($statuses[$module->getName()]) && $statuses[$module->getName()] === $status;
    }

    public function setActive(Module $module, bool $active): void
    {
        $this->setActiveByName($module->getName(), $active);
    }

    public function setActiveByName(string $name, bool $active): void
    {
        Platform::query()
            ->where('name_en', '=', $name)
            ->update([
                'is_active' => $active,
            ])
        ;

        $this->flushCache();
    }

    public function delete(Module $module): void
    {
        Platform::query()
            ->where('name_en', $module->getName())
            ->delete()
        ;
        $this->flushCache();
    }

    private function config(string $key, $default = null): mixed
    {
        return $this->config->get('modules.activators.file.' . $key, $default);
    }

    private function flushCache(): void
    {
        $this->cache
            ->store($this->config->get('modules.cache.driver'))
            ->forget($this->cacheKey)
        ;
    }

    private function getModuleStatuses(): array
    {
        if (null === $this->moduleStatuses) {
            $this->moduleStatuses = $this->cache
                ->remember(
                    $this->cacheKey,
                    $this->cacheLifetime,
                    static function () {
                        $platforms = PlatformService::getInstance()
                            ->getModules()
                            ->keyBy('name_en')
                        ;

                        return $platforms->map(static function ($platform) {
                            return (bool) $platform->is_active;
                        })->toArray();
                    }
                )
            ;
        }

        return $this->moduleStatuses;
    }
}
