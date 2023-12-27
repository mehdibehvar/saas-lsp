<?php

namespace App\Modules\LMS\Faculty\Repositories;

use App\Modules\LMS\Faculty\Entities\Faculty;
use Prettus\Repository\Eloquent\BaseRepository;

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
