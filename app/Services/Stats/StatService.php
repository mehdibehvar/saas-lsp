<?php

namespace App\Services\Stats;

use App\Contracts\StatsModuleInterface;
use Illuminate\Support\Collection;
use LogicException;
use UnexpectedValueException;

class StatService
{
    public function getStats(array $keys): array
    {
        $modules = $this->loadModules();

        $this->ensureNoDuplicateKeys($modules);

        return $modules
            ->flatMap(fn($module) => $module->getStats())
            ->filter(fn($stat) => in_array($stat->getKey(), $keys))
            ->mapWithKeys(fn($stat) => [$stat->getKey() => $stat->getValue()])
            ->toArray();
    }

    private function loadModules(): Collection
    {
        return collect(StatsLoader::all())
            ->map(function ($moduleClass) {
                $module = app($moduleClass);

                if (!$module instanceof StatsModuleInterface) {
                    throw new UnexpectedValueException("The module {$moduleClass} must implement StatsModuleInterface.");
                }

                return $module;
            });
    }

    private function ensureNoDuplicateKeys(Collection $modules): void
    {
        $allStats = $modules->flatMap(fn($module) => $module->getStats());

        $duplicates = $allStats->map(fn($key) => $key->getKey())->duplicates()->all();

        if (!empty($duplicates)) {
            throw new LogicException('Duplicate keys found in stats: ' . implode(', ', $duplicates));
        }
    }
}
