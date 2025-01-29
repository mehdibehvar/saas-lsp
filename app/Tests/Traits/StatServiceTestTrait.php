<?php

namespace App\Tests\Traits;

use App\Collections\StatsCollection;
use App\Contracts\StatsModuleInterface;
use App\Services\Stats\StatService;
use App\ValueObjects\Stat;
use Mockery;
use ReflectionClass;

trait StatServiceTestTrait
{
    private function prepareStatService(array $servicesData): StatService
    {
        $this->resetStatServices();

        $statService = new StatService();

        foreach ($servicesData as $moduleName => $data) {
            $service = $this->createTestService($data);
            app()->instance($moduleName, $service);
            StatService::addStatService($moduleName);
        }

        return $statService;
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

    private function resetStatServices(): void
    {
        $reflection = new ReflectionClass(StatService::class);
        $property = $reflection->getProperty('statServices');
        $property->setValue(null, []);
    }
}
