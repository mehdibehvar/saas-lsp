<?php

declare(strict_types=1);

namespace App\Tests\Builders;

use App\Collections\StatsCollection;
use App\Contracts\StatsModuleInterface;
use App\Exceptions\StatsException;
use App\Services\Stats\StatService;
use App\Tests\Traits\StatServiceTestTrait;
use App\ValueObjects\Stat;
use Faker\Factory;
use Mockery;

class StatServiceBuilder
{
    use StatServiceTestTrait;

    private array $servicesData = [];

    private function __construct(
        private string $currentService,
        private readonly array $stats = []
    ) {
        $this->servicesData[$currentService] = $stats;
    }

    public static function aStatService(): self
    {
        $faker = Factory::create();

        return new self(
            currentService: $faker->word(),
            stats: [
                $faker->word() => $faker->word(),
            ]
        );
    }

    public function withService(string $serviceName): self
    {
        $this->currentService = $serviceName;
        if (! isset($this->servicesData[$this->currentService])) {
            $this->servicesData[$this->currentService] = [];
        }

        return $this;
    }

    public function withStats(array $stats): self
    {
        $this->servicesData[$this->currentService] = array_merge(
            $this->servicesData[$this->currentService] ?? [],
            $stats
        );

        return $this;
    }

    public function build(): StatService
    {
        $this->registerStatServices($this->servicesData);

        return new StatService();
    }

    /**
     * @param array<string, array<string, string>> $servicesData
     */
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
        $this->appendToStatsConfig($moduleName);
    }

    private function createMockServiceWithData(array $data): StatsModuleInterface
    {
        $mockService = Mockery::mock(StatsModuleInterface::class);
        $mockService
            ->shouldReceive('getStats')
            ->andReturnUsing(fn () => $this->createStatsCollectionWithData($data));

        return $mockService;
    }

    /**
     * @throws StatsException
     */
    private function createStatsCollectionWithData(array $data): StatsCollection
    {
        $statsCollection = StatsCollection::getInstance();
        foreach ($data as $key => $value) {
            $statsCollection->add(new Stat($key, $value));
        }

        return $statsCollection;
    }
}
