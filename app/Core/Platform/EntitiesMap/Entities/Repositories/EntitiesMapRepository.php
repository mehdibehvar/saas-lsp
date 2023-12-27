<?php

namespace App\Core\Platform\EntitiesMap\Entities\Repositories;

use App\Core\Platform\EntitiesMap\Entities\Entities\EntitiesMap;
use Prettus\Repository\Eloquent\BaseRepository;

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
