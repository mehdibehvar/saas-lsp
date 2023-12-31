<?php

namespace App\Modules\LMS\Assessment\Repositories;

use App\Modules\LMS\Assessment\Entities\InterviewAnswerSheet;
use Prettus\Repository\Eloquent\BaseRepository;

class InterviewAnswerSheetRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
	];

    public function model()
    {
        return InterviewAnswerSheet::class;
    }
}
