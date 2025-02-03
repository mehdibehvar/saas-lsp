<?php

namespace App\Tests\Traits;

use App\Collections\StatsCollection;
use App\Contracts\StatsModuleInterface;
use App\Services\Stats\StatService;
use App\ValueObjects\Stat;
use Mockery;
use ReflectionClass;
use ReflectionException;

trait StatServiceTestTrait
{
    public static array $iconStructureKeys = [
        'url',
        'mime_type',
        'type',
        'format',
        'extension',
        'size',
        'human_readable_size',
        'name',
        'meta_data',
        'medium_thumbnail',
        'small_thumbnail',
        'dimension' ,
        'size_details'
    ];

    /**
     * @throws ReflectionException
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->resetTestState();
    }

    protected function prepareStatService(array $servicesData): StatService
    {
        $this->resetTestState();

        $statService = new StatService();
        $this->registerStatServices($servicesData);

        return $statService;
    }

    /**
     * Reset all singleton instances
     * @throws ReflectionException
     */
    private function resetTestState(): void
    {
        $this->resetSingleton(StatService::class, 'statServices', []);
        $this->resetSingleton(StatsCollection::class, 'instance', null);
    }

    private function registerStatServices(array $servicesData): void
    {
        foreach ($servicesData as $moduleName => $data) {
            $this->registerSingleStatService($moduleName, $data);
        }
    }

    private function registerSingleStatService(string $moduleName, array $data): void
    {
        $service = $this->createMockServiceWithData($data);
        app()->instance($moduleName, $service);
        StatService::addStatService($moduleName);
    }

    private function createMockServiceWithData(array $data): StatsModuleInterface
    {
        $mockService = Mockery::mock(StatsModuleInterface::class);
        $mockService->shouldReceive('getStats')
            ->andReturnUsing(fn() => $this->createStatsCollectionWithData($data));

        return $mockService;
    }

    private function createStatsCollectionWithData(array $data): StatsCollection
    {
        $statsCollection = StatsCollection::getInstance();
        $this->populateStatsCollection($statsCollection, $data);

        return $statsCollection;
    }

    private function populateStatsCollection(StatsCollection $collection, array $data): void
    {
        foreach ($data as $key => $value) {
            $collection->add(new Stat($key, $value));
        }
    }

    /**
     * @throws ReflectionException
     */
    private function resetSingleton(string $class, string $property, mixed $defaultValue = null): void
    {
        $reflection = new ReflectionClass($class);
        $property = $reflection->getProperty($property);
        $property->setValue(null, $defaultValue);
    }
}
