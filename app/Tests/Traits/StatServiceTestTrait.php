<?php

namespace App\Tests\Traits;

use App\Collections\StatsCollection;
use App\Contracts\StatsModuleInterface;
use App\Services\Stats\StatService;
use App\ValueObjects\Stat;

trait StatServiceTestTrait
{
    private function prepareStatService(array $servicesData): StatService
    {
        $serviceNames = [];
        foreach ($servicesData as $moduleName => $data) {
            $service = $this->createTestService($data, $moduleName);
            $serviceNames[] = $moduleName;
            app()->instance($moduleName, $service);
        }
        $this->updateStatsConfig($serviceNames);

        return new StatService();
    }

    private function createTestService(array $data, string $moduleName): object
    {
        return new class($data, $moduleName) implements StatsModuleInterface {
            public function __construct(public array $data, public readonly string $moduleName) {}

            public function getStats(): StatsCollection
            {
                $statsCollection = StatsCollection::getInstance();

                foreach ($this->data as $key => $value) {
                    $statsCollection->add(item: new Stat($key, $value));
                }

                return $statsCollection;
            }

            public function getModuleName(): string
            {
                return $this->moduleName;
            }
        };
    }

    private function updateStatsConfig(array $services): void
    {
        config(['stats' => $services]);
    }
}
