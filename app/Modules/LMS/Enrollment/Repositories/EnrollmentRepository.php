<?php

namespace App\Modules\LMS\Enrollment\Repositories;

use App\Modules\LMS\Enrollment\Entities\Enrollment;
use Prettus\Repository\Eloquent\BaseRepository;

class EnrollmentRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'user_id' => '=',
		'entity_type' => 'like',
		'entity_id' => '=',
		'is_active' => 'like',
	];

    public function model()
    {
        return Enrollment::class;
    }
}
