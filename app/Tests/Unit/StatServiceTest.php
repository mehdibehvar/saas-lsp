<?php

declare(strict_types=1);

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
use App\Tests\Builders\StatServiceBuilder;
use App\Tests\Traits\StatServiceTestTrait;
use Tests\TestCase;

/**
 * @internal
 *
 * @coversNothing
 */
final class StatServiceTest extends TestCase
{
    use StatServiceTestTrait;

    public function test_get_stats_returns_valid_data_from_custom_service(): void
    {
        // Arrange
        $statService = StatServiceBuilder::aStatService()
            ->withService('TestService')
            ->withStats([
                'key1' => 'value1',
                'key2' => 'value2',
            ])
            ->build();

        // Act
        $results = $statService->getStats(['key1', 'key2']);

        // Assert
        collect($results)->each(function ($statItem) {
            $expectedKeys = ['id', 'title', 'value', 'icon'];
            $actualKeys = collect($statItem)->keys();

            $this->assertEquals(
                $expectedKeys,
                $actualKeys->all(),
                'Stat item does not have the expected structure'
            );
        });
    }

    /**
     * @throws \ReflectionException
     */
    public function test_throws_exception_when_service_does_not_implement_interface(): void
    {
        // Arrange
        $invalidService = new class()
        {
            public function getStats(): array
            {
                return [
                    'key1' => 'value1',
                ];
            }
        };

        $this->resetTestState();
        app()->instance('InvalidService', $invalidService);
        $this->appendToStatsConfig('InvalidService');

        $statService = new StatService();

        // Act & Assert
        $this->expectException(StatsException::class);
        $statService->getStats(['key1']);
    }

    public function test_throws_exception_for_invalid_stat_value_type(): void
    {
        // Arrange
        $statService = StatServiceBuilder::aStatService()
            ->withService('InvalidService')
            ->withStats([
                'key1' => new \stdClass(),
            ])
            ->build();

        // Act & Assert
        $this->expectException(StatsException::class);
        $statService->getStats(['key1']);
    }

    public function test_throws_exception_for_duplicate_stat_keys(): void
    {
        // Arrange
        $statService = StatServiceBuilder::aStatService()
            ->withService('ServiceOne')
            ->withStats([
                'key1' => 'value1',
            ])
            ->withService('ServiceTwo')
            ->withStats([
                'key1' => 'value2',
            ])
            ->build();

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
