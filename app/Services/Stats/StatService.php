<?php

namespace App\Services\Stats;

use App\Contracts\StatsModuleInterface;
use Illuminate\Support\Collection;
use RuntimeException;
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
        return collect(StatsLoader::all())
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
        $stats = [];
        foreach ($modules as $module) {
            $moduleName = $module->getModuleName();

            foreach ($module->getStats()->toArray() as $key => $value) {
                $prefixedKey = "{$moduleName}_{$key}";

                $this->checkDuplicateKey($prefixedKey, $stats);

                $stats[$prefixedKey] = $value;
            }
        }

        return $stats;
    }

    private function checkDuplicateKey(string $key, array $stats): void
    {
        if (array_key_exists($key, $stats)) {
            throw new RuntimeException("Duplicate keys found in stats: {$key}");
        }
    }

}
