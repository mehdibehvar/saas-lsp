<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Tests\Unit;

use App\Exceptions\StatsException;
use App\Services\Stats\StatService;
use App\Tests\Traits\StatServiceTestTrait;
use App\ValueObjects\Stat;
use Mockery;
use Tests\TestCase;

/**
 * @internal
 *
 * @coversNothing
 */
final class StatServiceTest extends TestCase
{
    use StatServiceTestTrait;

    protected function tearDown(): void
    {
        Mockery::close();
    }

    public function test_get_stats_returns_valid_data_from_custom_service(): void
    {
        // Arrange
        $statService = $this->prepareStatService([
            'TestService' => [
                'key1' => 'value1',
                'key2' => 'value2',
            ],
        ]);

        // Act
        $result = $statService->getStats(['key1', 'key2']);

        // Assert
        self::assertSame([
            'key1' => [
                'id'    => md5('key1'),
                'title' => 'key1',
                'value' => 'value1',
                'icon'  => Stat::DEFAULT_ICON,
            ],
            'key2' => [
                'id'    => md5('key2'),
                'title' => 'key2',
                'value' => 'value2',
                'icon'  => Stat::DEFAULT_ICON,
            ],
        ], $result);
    }

    public function test_throws_exception_when_service_does_not_implement_interface(): void
    {
        // Arrange
        $invalidService = new class {
            public function getStats()
            {
                return [
                    'key1' => 'value1',
                ];
            }
        };

        $this->resetTestState();
        app()->instance('InvalidService', $invalidService);
        StatService::addStatService('InvalidService');

        $statService = new StatService();

        // Act & Assert
        $this->expectException(StatsException::class);
        $statService->getStats(['key1']);
    }

    public function test_throws_exception_for_invalid_stat_value_type(): void
    {
        // Arrange
        $statService = $this->prepareStatService([
            'InvalidService' => [
                'key1' => new \stdClass(),
            ],
        ]);

        // Act & Assert
        $this->expectException(StatsException::class);
        $statService->getStats(['key1']);
    }

    public function test_throws_exception_for_duplicate_stat_keys(): void
    {
        // Arrange
        $statService = $this->prepareStatService([
            'ServiceOne' => [
                'key1' => 'value1',
            ],
            'ServiceTwo' => [
                'key1' => 'value2',
            ],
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
