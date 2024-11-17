<?php

namespace App\Console\Commands;

use App\Core\Platform\Entities\Platform;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Services\EntitiesMapService;
use App\Services\FetchEntitiesMapService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class FetchEntitiesMap extends Command
{
    protected $signature = 'fetch:entitiesMap';

    protected $description = 'Register or update entities map into database';

    public function handle()
    {
        $this->info(' ');
        $this->info('Starting ...');

        Cache::forget('morph_map_relations');
        EntitiesMapService::getInstance()->reset();

        $dataEntities = Platform::query()
            ->where('type', '=', 'entity')
            ->select(['namespace', 'name_fa'])
            ->pluck('name_fa', 'namespace')
            ->toArray();

        $entities = FetchEntitiesMapService::handle();

        foreach ($entities as $key => $entity) {
            $entities[$key]['payload'] = json_encode(
                [
                    'toPersian' => $dataEntities[$entity['namespace']] ?? ''
                ],
                JSON_UNESCAPED_UNICODE
            );
        }

        EntitiesMap::query()->delete();
        EntitiesMap::query()->insert($entities);

        $this->info('DONE!');
    }
}
