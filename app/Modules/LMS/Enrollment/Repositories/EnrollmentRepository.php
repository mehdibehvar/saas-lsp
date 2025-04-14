<?php

namespace App\Modules\LMS\Enrollment\Repositories;

use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Repositories\BaseRepository;

class EnrollmentRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'user_id' => '=',
		'entity_type' => 'like',
		'entity_id' => '=',
		'is_active' => 'like',
        'user.mobile' => 'like',
        'user.email' => 'like',
        'user.national_code' => 'like',
        'user.real_name' => 'like',
        'user.display_name' => 'like',
	];

    public function model()
    {
        return Enrollment::class;
    }
}
