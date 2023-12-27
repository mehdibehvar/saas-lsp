<?php

namespace App\Modules\LMS\Enrollment\Repositories;

use App\Modules\LMS\Enrollment\Entities\Certification;
use Prettus\Repository\Eloquent\BaseRepository;

class CertificationRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'username' => 'like',
		'course_name' => 'like',
		'grade' => 'like',
		'hash' => 'like',
		'user_id' => '=',
	];

    public function model()
    {
        return Certification::class;
    }
}
