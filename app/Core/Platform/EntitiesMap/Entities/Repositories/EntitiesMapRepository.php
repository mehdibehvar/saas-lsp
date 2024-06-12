<?php

namespace App\Core\Platform\EntitiesMap\Entities\Repositories;

use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Repositories\BaseRepository;

class EntitiesMapRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id' => '=',
        'table_name' => 'like',
        'namespace' => 'like',
    ];

    public function model()
    {
        return EntitiesMap::class;
    }
}
