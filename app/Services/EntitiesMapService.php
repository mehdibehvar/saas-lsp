<?php

namespace App\Services;

use App\Models\Contracts\BaseModelContract;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Filesystem\Filesystem;

class EntitiesMapService
{
    private static self $instance;

    private array $entitiesMap = [];

    private function __construct(
        private readonly Filesystem $files
    ) {
        $result = $this->setMap();
        if (!$result) {
            throw new \RuntimeException("Failed to set entities map");
        }
    }

    private function __clone(): void
    {
    }

    public function __wakeup(): void
    {
        throw new \Exception('Cannot unserialize a EntitiesMapService.');
    }

    public static function getInstance(): self
    {
        if (! isset(self::$instance) || empty(self::$instance)) {
            self::$instance = new self(new Filesystem());

            return self::$instance;
        }

        return self::$instance;
    }

    public static function enforceMorphMap(): bool
    {
        $map = self::getInstance()->getMap();
        if (empty($map)) {
            throw new \RuntimeException("No entities map found");
        }

        Relation::enforceMorphMap($map);

        return true;
    }

    public static function allTableName(): array
    {
        $map = self::getInstance()->getMap();

        return array_keys($map);
    }

    public static function getNamespaceModel($tableName): ?string
    {
        $map = self::getInstance()->getMap();

        if (
            empty($map[$tableName])
            || ! is_subclass_of($map[$tableName], BaseModelContract::class)
        ) {
            return null;
        }

        return $map[$tableName];
    }

    public static function getEntity(?string $entityType, ?int $entityId): ?BaseModelContract
    {
        if (null === $entityId || null === $entityType) {
            return null;
        }

        $namespace = self::getNamespaceModel($entityType);
        if (null === $namespace) {
            return null;
        }

        return $namespace::query()->find($entityId);
    }

    public function getMap(): array
    {
        return $this->entitiesMap;
    }

    private function setMap(): bool
    {
        $cached = $this->getCachedMapPath();
        if (file_exists($cached)) {
            $map = require $cached;
            if (! empty($map) && is_array($map)) {
                $this->entitiesMap = $map;

                return true;
            }
        }

        $this->entitiesMap = collect(FetchEntitiesMapService::handle())
            ->pluck('namespace', 'table_name')
            ->toArray()
        ;

        $this->files->put(
            $cached,
            '<?php return '.var_export($this->entitiesMap, true).';'.PHP_EOL
        );

        return ! empty($this->entitiesMap);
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
            throw new \RuntimeException("Failed to set entities map");
        }

        return true;
    }

    private function getCachedMapPath(): string
    {
        return base_path('bootstrap/cache/morph_map_entities.php');
    }
}
