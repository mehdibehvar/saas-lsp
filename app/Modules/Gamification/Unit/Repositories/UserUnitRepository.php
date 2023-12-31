<?php

namespace App\Modules\Gamification\Unit\Repositories;

use App\Modules\Gamification\Unit\Entities\UserUnit;
use Prettus\Repository\Eloquent\BaseRepository;

class UserUnitRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'type' => 'in',
		'unit_id' => '=',
		'event_id' => '=',
		'count' => 'like',
		'entity_type' => 'like',
		'entity_id' => 'like',
	];

    public function model()
    {
        return UserUnit::class;
    }
}
