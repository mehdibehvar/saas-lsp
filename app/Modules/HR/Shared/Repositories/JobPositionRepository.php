<?php

namespace App\Modules\HR\Shared\Repositories;

use App\Modules\HR\Shared\Entities\JobPosition;
use App\Repositories\BaseRepository;

class JobPositionRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'title' => 'like',
		'responsibility' => 'like',
		'benefit' => 'like',
		'requirement' => 'like',
		'city' => 'like',
		'age' => 'like',
		'url' => '=',
		'active_until' => '=',
	];

    public function model()
    {
        return JobPosition::class;
    }
}
