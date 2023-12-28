<?php

namespace App\Modules\LMS\Enrollment\Repositories;

use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use Prettus\Repository\Eloquent\BaseRepository;

class EnrollmentLogRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'product_item_id' => '=',
		'user_id' => '=',
		'visit_count' => 'like',
	];

    public function model()
    {
        return EnrollmentLog::class;
    }
}
