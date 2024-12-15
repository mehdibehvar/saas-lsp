<?php

namespace App\Tests\Unit;

use App\Collections\StatsCollection;
use App\Contracts\StatsModuleInterface;
use App\Services\Stats\StatService;
use App\Services\Stats\StatsLoader;
use InvalidArgumentException;
use Mockery;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use TypeError;

class StatServiceTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
    }

    public function test_get_stats_returns_prefixed_keys_from_custom_service()
    {
        // Arrange
        $statService = $this->prepareStatService([
            'TestService' => ['key1' => 'value1', 'key2' => 'value2'],
        ]);

        // Act
        $result = $statService->getStats(['TestService_key1', 'TestService_key2']);

        // Assert
        $this->assertEquals([
            'TestService_key1' => 'value1',
            'TestService_key2' => 'value2',
        ], $result);
    }

    public function test_exception_thrown_if_service_does_not_implement_interface()
    {
        // Arrange
        $invalidService = new class {
            public function getStats()
            {
                return ['key1' => 'value1'];
            }
        };
        $this->mockStatsLoader(['InvalidService']);
        app()->instance('InvalidService', $invalidService);

        $statService = new StatService();

        // Act & Assert
        $this->expectException(TypeError::class);
        $statService->getStats(['key1']);
    }

    public function test_exception_thrown_for_invalid_stat_values_with_prefixed_keys()
    {
        // Arrange
        $statService = $this->prepareStatService([
            'InvalidService' => ['key1' => new \stdClass()],
        ]);

        // Act & Assert
        $this->expectException(InvalidArgumentException::class);
        $statService->getStats(['InvalidService_key1']);
    }

    public function test_exception_thrown_for_duplicate_prefixed_keys()
    {
        // Arrange
        $serviceOne = $this->createTestService(['key1' => 'value1'], 'ServiceOne');
        $serviceTwo = $this->createTestService(['key1' => 'value2'], 'ServiceOne');

        $this->mockStatsLoader(['ServiceOne', 'ServiceTwo']);
        app()->instance('ServiceOne', $serviceOne);
        app()->instance('ServiceTwo', $serviceTwo);

        $statService = new StatService();

        // Act & Assert
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Duplicate keys found in stats: ServiceOne_key1');
        $statService->getStats(['ServiceOne_key1', 'ServiceOne_key1']);
    }

    private function prepareStatService(array $servicesData): StatService
    {
        $serviceNames = [];
        foreach ($servicesData as $moduleName => $data) {
            $service = $this->createTestService($data, $moduleName);
            $serviceNames[] = $moduleName;
            app()->instance($moduleName, $service);
        }
        $this->mockStatsLoader($serviceNames);

        return new StatService();
    }

    private function createTestService(array $data, string $moduleName): object
    {
        return new class($data, $moduleName) implements StatsModuleInterface {
            public function __construct(public array $data, public readonly string $moduleName) {}

            public function getStats(): StatsCollection
            {
                return new StatsCollection($this->data);
            }

            public function getModuleName(): string
            {
                return $this->moduleName;
            }
        };
    }

    private function mockStatsLoader(array $services): void
    {
        $mockLoader = Mockery::mock('overload:' . StatsLoader::class);
        $mockLoader->shouldReceive('all')->andReturn($services);
    }
}
