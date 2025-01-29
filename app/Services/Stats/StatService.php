<?php

namespace App\Services\Stats;

use App\Contracts\StatsModuleInterface;
use App\Exceptions\StatsException;
use Illuminate\Support\Collection;

class StatService
{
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
            fn($key) => in_array($key, $keys, true),
            ARRAY_FILTER_USE_KEY
        );
    }

    private function loadModules(): Collection
    {
        $statServices = config('stats');
        return collect($statServices)
            ->map(function ($moduleClass) {
                $module = app($moduleClass);

                if (!$module instanceof StatsModuleInterface) {
                    throw StatsException::invalidModule($moduleClass);
                }

                return $module;
            });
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
