<?php

namespace App\Core\General\Services\EntityMap;

use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Enums\PlatformType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class EntityMap
{
    protected array $map;

    public function __construct()
    {
        $this->map = Cache::remember('entity_map', 60 * 60 * 24 * 7, function () {
            $platforms = Platform::query()
                ->where('type', '=', PlatformType::Entity->value)
                ->where('is_active', '=', 1)
                ->get(['slug', 'name_fa', 'name_en', 'namespace']);

            $data = [];
            foreach ($platforms as $platform) {
                $data[$platform->name_en] = $platform->only(['slug', 'name_fa', 'namespace']);
            }

            return $data;
        });
    }

    public function exists(?string $entityType): bool
    {
        if (! $entityType) {
            return false;
        }

        return isset($this->map[$entityType]);
    }

    public function toPersian(?string $entityType)
    {
        if (! $entityType || ! isset($this->map[$entityType]['name_fa'])) {
            return;
        }

        return $this->map[$entityType]['name_fa'];
    }

    public function getSlug(?string $entityType)
    {
        if (! $entityType || ! isset($this->map[$entityType]['slug'])) {
            return;
        }

        return $this->map[$entityType]['slug'];
    }

    public function getNamespace(?string $entityType)
    {
        if (! $entityType || ! isset($this->map[$entityType]['namespace'])) {
            return;
        }

        return $this->map[$entityType]['namespace'];
    }

    public function getEntity(?string $entityType, ?int $entityId): ?Model
    {
        $model = $this->getNamespace($entityType);
        if (! $model || !\method_exists($model, 'query')) {
            return null;
        }

        return $model::query()->find($entityId);
    }
}
