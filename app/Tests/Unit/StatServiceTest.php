<?php

namespace App\Tests\Unit;

use App\Collections\StatsCollection;
use App\Contracts\StatsModuleInterface;
use App\Services\Stats\StatService;
use App\ValueObjects\Stat;
use InvalidArgumentException;
use Mockery;
use Tests\TestCase;
use RuntimeException;
use TypeError;

class StatServiceTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
    }

    public function test_get_stats_returns_keys_from_custom_service()
    {
        // Arrange
        $statService = $this->prepareStatService([
            'TestService' => ['key1' => 'value1', 'key2' => 'value2'],
        ]);

        // Act
        $result = $statService->getStats(['key1', 'key2']);

        // Assert
        $this->assertEquals([
            'key1' => 'value1',
            'key2' => 'value2',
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
        $this->updateStatsConfig(['InvalidService']);
        app()->instance('InvalidService', $invalidService);

        $statService = new StatService();

        // Act & Assert
        $this->expectException(TypeError::class);
        $statService->getStats(['key1']);
    }

    public function test_exception_thrown_for_invalid_stat_values()
    {
        // Arrange
        $statService = $this->prepareStatService([
            'InvalidService' => ['key1' => new \stdClass()],
        ]);

        // Act & Assert
        $this->expectException(InvalidArgumentException::class);
        $statService->getStats(['key1']);
    }

    public function test_exception_thrown_for_duplicate_keys()
    {
        // Arrange
        $serviceOne = $this->createTestService(['key1' => 'value1'], 'ServiceOne');
        $serviceTwo = $this->createTestService(['key1' => 'value2'], 'ServiceTwo'); // Duplicate keys

        $this->updateStatsConfig(['ServiceOne', 'ServiceTwo']);
        app()->instance('ServiceOne', $serviceOne);
        app()->instance('ServiceTwo', $serviceTwo);

        $statService = new StatService();

        // Act & Assert
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Duplicate keys found in stats: key1');
        $statService->getStats(['key1', 'key1']);
    }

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
