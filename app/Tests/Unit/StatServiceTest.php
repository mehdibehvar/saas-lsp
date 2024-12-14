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
        $testService = $this->createTestService([
            'key1' => 'value1',
            'key2' => 'value2',
        ], 'TestService');

        $this->mockStatsLoader(['TestService']);
        app()->instance('TestService', $testService);

        $statService = new StatService();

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
                return [
                    'key1' => 'value1'
                ];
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
        $invalidService = $this->createTestService([
            'key1' => new \stdClass(),
        ], 'InvalidService');

        $this->mockStatsLoader(['InvalidService']);
        app()->instance('InvalidService', $invalidService);

        $statService = new StatService();

        // Act & Assert
        $this->expectException(InvalidArgumentException::class);
        $statService->getStats(['InvalidService_key1']);
    }

    public function test_exception_thrown_for_duplicate_prefixed_keys()
    {
        // Arrange
        $serviceOne = $this->createTestService([
            'key1' => 'value1',
        ], 'ServiceOne');

        $serviceTwo = $this->createTestService([
            'key1' => 'value2',
        ], 'ServiceOne');

        $this->mockStatsLoader(['ServiceOne', 'ServiceTwo']);
        app()->instance('ServiceOne', $serviceOne);
        app()->instance('ServiceTwo', $serviceTwo);

        $statService = new StatService();

        // Act & Assert
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Duplicate keys found in stats: ServiceOne_key1');
        $statService->getStats(['ServiceOne_key1']);
    }

    private function createTestService(array $data, string $moduleName): object
    {
        return new class($data,$moduleName) implements StatsModuleInterface {

            public function __construct(public array $data,public readonly string $moduleName){}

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
