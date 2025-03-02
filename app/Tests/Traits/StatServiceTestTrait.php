<?php

declare(strict_types=1);

namespace App\Tests\Traits;

use App\Collections\StatsCollection;
use ReflectionClass;
use ReflectionException;

trait StatServiceTestTrait
{
    /**
     * @throws ReflectionException
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->resetTestState();
    }

    protected function appendToStatsConfig(string $moduleClass): void
    {
        $currentConfig = config('stats', []);

        if (! in_array($moduleClass, $currentConfig, true)) {
            config([
                'stats' => [...$currentConfig, $moduleClass],
            ]);
        }
    }

    /**
     * Reset all singleton instances
     *
     * @throws ReflectionException
     */
    private function resetTestState(): void
    {
        $this->resetSingleton(StatsCollection::class, 'instance');
        config([
            'stats' => [],
        ]);
    }

    /**
     * @throws ReflectionException
     */
    private function resetSingleton(
        string $class,
        string $property,
        $defaultValue = null
    ): void {
        $reflection = new ReflectionClass($class);
        $property = $reflection->getProperty($property);
        $property->setValue(null, $defaultValue);
    }
}
