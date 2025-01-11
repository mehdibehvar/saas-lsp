<?php

namespace App\Services;

use App\Models\Contracts\BaseModelContract;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Filesystem\Filesystem;

class EventsMapService
{
    private static self $instance;

    private array $events = [];

    private function __construct(
        private readonly Filesystem $files,
        private readonly FetchBusinessEventService $fetchBusinessEventService,
        private readonly string $basePath,
    ) {
        $result = $this->setMap();
        if (!$result) {
            throw new \RuntimeException("Failed to set events map");
        }
    }

    private function __clone(): void
    {
    }

    public function __wakeup(): void
    {
        throw new \Exception('Cannot unserialize a BalanceState.');
    }

    public static function getInstance(?string $basePath = null): self
    {
        if (! isset(self::$instance) || empty(self::$instance)) {
            self::$instance = new self(
                new Filesystem(),
                new FetchBusinessEventService(),
                $basePath ?? base_path(),
            );

            return self::$instance;
        }

        return self::$instance;
    }

    public function getEvents(): array
    {
        return $this->events;
    }

    private function setMap(): bool
    {
        $cached = $this->getCachedMapPath();
        if (file_exists($cached)) {
            $map = require $cached;
            if (! empty($map) && is_array($map)) {
                $this->events = $map;

                return true;
            }
        }

        $this->events = $this->fetchBusinessEventService->handle($this->basePath);

        $this->files->put(
            $cached,
            '<?php return '.var_export($this->events, true).';'.PHP_EOL
        );

        return ! empty($this->events);
    }

    public function removeCached(): bool
    {
        $cached = $this->getCachedMapPath();
        if (!file_exists($cached)) {
            return true;
        }

        return $this->files->delete($cached);
    }

    public function reset(): bool
    {
        $this->removeCached();
        $result = $this->setMap();
        if (!$result) {
            throw new \RuntimeException("Failed to set events map");
        }

        return true;
    }

    private function getCachedMapPath(): string
    {
        return $this->basePath . '/bootstrap/cache/events_map.php';
    }
}
