<?php

namespace App\Core\General\Services\EntityMap;

use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Enums\PlatformType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class EntityMap
{
    protected Collection $map;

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

            return collect($data);
        });
    }

    public function exists(?string $key): bool
    {
        if (!$key) {
            return false;
        }

        return $this->map->has($key);
    }

    public function toPersian(?string $key)
    {
        if (!$key || !$this->map->has($key)) {
            return;
        }

        return $this->map->get($key)['name_fa'] ?? null;
    }

    public function getKeyByNamespace($namespace)
    {
        return $this->map->where('namespace', '=', $namespace)->keys()->first() ?? null;
    }

    public function getSlug(?string $key)
    {
        if (!$key || !$this->map->has($key)) {
            return;
        }

        return $this->map->get($key)['slug'] ?? null;
    }

    public function getNamespace(?string $key)
    {
        if (!$key || !$this->map->has($key)) {
            return;
        }

        return $this->map->get($key)['namespace'] ?? null;
    }

    public function getEntity(?string $key, ?int $id): ?Model
    {
        $model = $this->getNamespace($key);
        if (!$model || !\method_exists($model, 'query')) {
            return null;
        }

        return $model::query()->find($id);
    }
}
