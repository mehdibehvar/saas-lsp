<?php

namespace App\Tests\Unit;


use App\Exceptions\StatsException;
use App\Services\Stats\StatService;
use App\Tests\Traits\StatServiceTestTrait;
use App\ValueObjects\Stat;
use Mockery;
use Tests\TestCase;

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
            'key1' =>  [
                'id'    => md5('key1'),
                'title' => 'key1',
                'value' => 'value1',
                'icon'  => Stat::DEFAULT_ICON
            ],
            'key2' =>  [
                'id'    => md5('key2'),
                'title' => 'key2',
                'value' => 'value2',
                'icon'  => Stat::DEFAULT_ICON
            ],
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
        $this->expectException(StatsException::class);
        $statService->getStats(['key1']);
    }

    public function test_exception_thrown_for_invalid_stat_values()
    {
        // Arrange
        $statService = $this->prepareStatService([
            'InvalidService' => ['key1' => new \stdClass()],
        ]);

        // Act & Assert
        $this->expectException(StatsException::class);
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
        $this->expectException(StatsException::class);
        $this->expectExceptionMessage(
            str_replace(
            ':key',
            'key1',
            StatsException::DUPLICATE_STAT_KEY
        )
        );

        $statService->getStats(['key1']);
    }

}
