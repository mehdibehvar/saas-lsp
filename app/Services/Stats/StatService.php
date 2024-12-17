<?php

namespace App\Services\Stats;

use App\Contracts\StatsModuleInterface;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use TypeError;

class StatService
{
    public function getStats(array $keys): array
    {
        $modules = $this->loadModules();

        $stats = $this->getStatsData($modules);

        $filteredStats = array_filter(
            $stats,
            fn($key) => in_array($key, $keys, true),
            ARRAY_FILTER_USE_KEY
        );

        return empty($filteredStats)
            ? throw ValidationException::withMessages(['keys' => 'No stats available for the provided keys.'])
            : $filteredStats;
    }

    private function loadModules(): Collection
    {
        $statServices = config('stats');
        return collect($statServices)
            ->map(function ($moduleClass) {
                $module = app($moduleClass);

                if (!$module instanceof StatsModuleInterface) {
                    throw new TypeError("The module {$moduleClass} must implement StatsModuleInterface.");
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

}
