<?php

namespace App\Tests\Traits;

use App\Collections\StatsCollection;
use App\Contracts\StatsModuleInterface;
use App\Services\Stats\StatService;
use App\ValueObjects\Stat;
use Mockery;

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

    private function createTestService(array $data): StatsModuleInterface
    {
        $mockService = Mockery::mock(StatsModuleInterface::class);

        $mockService->shouldReceive('getStats')
            ->andReturnUsing(function() use ($data) {
                $statsCollection = StatsCollection::getInstance();
                foreach ($data as $key => $value) {
                    $statsCollection->add(value: new Stat($key, $value));
                }
                return $statsCollection;
            });

        return $mockService;
    }

    private function updateStatsConfig(array $services): void
    {
        config(['stats' => $services]);
    }
}
