<?php

namespace App\Core\Providers;

use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;

class MorphMapServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $map = Cache::remember('morph-map-relations', function () {
            return EntitiesMap::query()->pluck('namespace', 'table_name');
        });
        Relation::enforceMorphMap($map);
    }
}
