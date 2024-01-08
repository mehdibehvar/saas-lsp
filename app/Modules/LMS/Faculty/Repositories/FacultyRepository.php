<?php

namespace App\Modules\LMS\Faculty\Repositories;

use App\Modules\LMS\Faculty\Entities\Faculty;
use App\Repositories\BaseRepository;

class FacultyRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'user_id' => '=',
		'type' => 'in',
		'status' => 'like',
	];

    public function model()
    {
        return Faculty::class;
    }
}
