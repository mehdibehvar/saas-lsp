<?php

namespace App\Core\General\Services\EntityMap;

use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Enums\PlatformType;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Cache;

class EntityMap
{
    protected Collection $map;

    public function __construct()
    {
        $this->map = Cache::remember('entity_map', 60 * 60 * 24 * 7, function () {
            return Platform::query()
                ->where('type', '=', PlatformType::Entity->value)
                ->where('is_active', '=', 1)
                ->get(['slug', 'name_fa', 'name_en', 'namespace']);
        });
    }

    public function enforceMorphMap()
    {
        Relation::enforceMorphMap($this->map->pluck('namespace', 'name_en')->toArray());
    }

    public function exists(?string $key, string $type = 'name_en'): bool
    {
        if (!$key) {
            return false;
        }

        return (bool)$this->map->where($type, '=', $key)->first();
    }

    public function toPersian(?string $key, string $type = 'name_en')
    {
        if (!$key || !($item = $this->map->where($type, '=', $key)->first())) {
            return;
        }

        return $item->name_fa ?? null;
    }

    public function getNameEn(?string $key, string $type = 'namespace')
    {
        if (!$key || !($item = $this->map->where($type, '=', $key)->first())) {
            return;
        }

        return $item->name_en ?? null;
    }

    public function getSlug(?string $key, string $type = 'name_en')
    {
        if (!$key || !($item = $this->map->where($type, '=', $key)->first())) {
            return;
        }

        return $item->slug ?? null;
    }

    public function getNamespace(?string $key, string $type = 'name_en')
    {
        if (!$key || !($item = $this->map->where($type, '=', $key)->first())) {
            return;
        }

        return $item->namespace ?? null;
    }

    public function getEntity(?string $key, ?int $id, string $type = 'name_en'): ?Model
    {
        if (!$key || !$id) {
            return null;
        }
        $model = $this->getNamespace($key, $type);
        if (!$model || !\method_exists($model, 'query')) {
            return null;
        }

        return $model::query()->find($id);
    }
}
