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

namespace App\Services\Stats;

use App\Contracts\StatsModuleInterface;
use App\Exceptions\StatsException;
use Illuminate\Support\Collection;

class StatService
{
    private static array $statServices = [];

    public static function addStatService(string $serviceClass): void
    {
        if (!in_array($serviceClass, self::$statServices)) {
            self::$statServices[] = $serviceClass;
        }
    }

    /**
     * @throws StatsException
     */
    public function getStats(array $keys): array
    {
        $modules = $this->loadModules();

        $stats = $this->getStatsData($modules);

        $this->validateRequestedKeys($keys, $stats);

        return array_filter(
            $stats,
            static fn ($key) => \in_array($key, $keys, true),
            ARRAY_FILTER_USE_KEY
        );
    }

    private function loadModules(): Collection
    {
        return collect(self::$statServices)
            ->map(static function ($moduleClass) {
                $module = app($moduleClass);

                if (!$module instanceof StatsModuleInterface) {
                    throw StatsException::invalidModule($moduleClass);
                }

                return $module;
            })
        ;
    }

    private function getStatsData(Collection $modules): array
    {
        $allStats = [];

        foreach ($modules as $module) {
            $allStats += $module->getStats()->toArray();
        }

        return $allStats;
    }

    /**
     * @throws StatsException
     */
    private function validateRequestedKeys(array $requestedKeys, array $availableStats): void
    {
        $missingKeys = array_diff($requestedKeys, array_keys($availableStats));

        if (!empty($missingKeys)) {
            throw StatsException::keysNotFound($missingKeys);
        }
    }
}
