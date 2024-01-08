<?php

namespace App\Core\AutoAction\Repositories;

use App\Core\AutoAction\Entities\AutoAction;
use App\Repositories\BaseRepository;

class AutoActionRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'created_by' => '=',
		'event_id' => '=',
	];

    public function model()
    {
        return AutoAction::class;
    }
}
