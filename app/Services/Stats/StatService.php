<?php

namespace App\Services\Stats;

use App\Collections\StatsCollection;
use App\Contracts\StatsModuleInterface;
use App\ValueObjects\Stat;
use Illuminate\Support\Collection;
use TypeError;

class StatService
{
    public function getStats(array $keys): array
    {
        $modules = $this->loadModules();

        $stats = $this->prepareStatsData($modules);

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
                    throw new TypeError("The module {$moduleClass} must implement StatsModuleInterface.");
                }

                return $module;
            });
    }

    private function prepareStatsData(Collection $modules): array
    {
        $stats = StatsCollection::getInstance();

        foreach ($modules as $module) {
            $moduleName = $module->getModuleName();

            foreach ($module->getStats()->toArray() as $key => $value) {
                $prefixedKey = "{$moduleName}_{$key}";
                $stat = new Stat($prefixedKey, $value);
                $stats->add($stat);
            }
        }

        return $stats->toArray();
    }

}
