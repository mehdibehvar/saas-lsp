<?php

namespace App\Core\SuperType\Repositories;

use App\Core\SuperType\Entities\SuperType;
use Prettus\Repository\Eloquent\BaseRepository;

class SuperTypeRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'creator_id' => '=',
		'entity_type' => 'like',
		'name_en' => 'like',
	];

    public function model()
    {
        return SuperType::class;
    }
}
