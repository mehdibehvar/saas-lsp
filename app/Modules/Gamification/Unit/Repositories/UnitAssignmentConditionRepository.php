<?php

namespace App\Modules\Gamification\Unit\Repositories;

use App\Modules\Gamification\Unit\Entities\UnitAssignmentCondition;
use Prettus\Repository\Eloquent\BaseRepository;

class UnitAssignmentConditionRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => 'like',
		'unit_id' => '=',
		'event_id' => '=',
	];

    public function model()
    {
        return UnitAssignmentCondition::class;
    }
}
