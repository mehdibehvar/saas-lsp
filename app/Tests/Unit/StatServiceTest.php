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

    public function test_get_stats_returns_correct_data_from_custom_service()
    {
        // Arrange
        $testService = $this->createTestService([
            'key1' => 'value1',
            'key2' => 'value2',
        ]);
        $this->mockStatsLoader(['TestService']);
        app()->instance('TestService', $testService);

        $statService = new StatService();

        // Act
        $result = $statService->getStats(['key1', 'key2']);

        // Assert
        $this->assertEquals(['key1' => 'value1', 'key2' => 'value2'], $result);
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

    public function test_exception_thrown_for_invalid_stat_values()
    {
        // Arrange
        $invalidService = $this->createTestService([
            'key1' => new \stdClass(),
        ]);

        $this->mockStatsLoader(['InvalidService']);
        app()->instance('InvalidService', $invalidService);

        $statService = new StatService();

        // Act & Assert
        $this->expectException(InvalidArgumentException::class);
        $statService->getStats(['key1', 'key2']);
    }

    public function test_exception_thrown_for_duplicate_keys_from_multiple_services()
    {
        // Arrange
        $serviceOne = $this->createTestService([
            'key1' => 'value1',
            'key2' => 'value2',
        ]);

        $serviceTwo = $this->createTestService([
            'key2' => 'value_duplicate',
            'key3' => 'value3',
        ]);

        $this->mockStatsLoader(['ServiceOne', 'ServiceTwo']);
        app()->instance('ServiceOne', $serviceOne);
        app()->instance('ServiceTwo', $serviceTwo);

        $statService = new StatService();

        // Act & Assert
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Duplicate keys found in stats: key2');
        $statService->getStats(['key1', 'key2', 'key3']);
    }

    private function createTestService(array $data): object
    {
        return new class($data) implements StatsModuleInterface {
            private array $data;

            public function __construct(array $data)
            {
                $this->data = $data;
            }

            public function getStats(): StatsCollection
            {
                return new StatsCollection($this->data);
            }
        };
    }

    private function mockStatsLoader(array $services): void
    {
        $mockLoader = Mockery::mock('overload:' . StatsLoader::class);
        $mockLoader->shouldReceive('all')->andReturn($services);
    }
}
