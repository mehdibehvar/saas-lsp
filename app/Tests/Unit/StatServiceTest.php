<?php

namespace App\Tests\Unit;


use App\Services\Stats\StatService;
use App\Tests\Traits\StatServiceTestTrait;
use InvalidArgumentException;
use Mockery;
use Tests\TestCase;
use RuntimeException;
use TypeError;

class StatServiceTest extends TestCase
{
    use StatServiceTestTrait;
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
        $statService = $this->prepareStatService([
            'ServiceOne' => ['key1' => 'value1'],
            'ServiceTwo' => ['key1' => 'value2'],
        ]);

        // Act & Assert
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Duplicate keys found in stats: key1');

        $statService->getStats(['key1']);
    }

}
