<?php

namespace App\Modules\LMS\Enrollment\Repositories;

use App\Modules\LMS\Enrollment\Entities\ChapterEnrollment;
use Prettus\Repository\Eloquent\BaseRepository;

class ChapterEnrollmentRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'user_id' => '=',
		'chapter_id' => '=',
		'category_id' => '=',
	];

    public function model()
    {
        return ChapterEnrollment::class;
    }
}
