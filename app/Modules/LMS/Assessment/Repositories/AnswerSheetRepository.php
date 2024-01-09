<?php

namespace App\Modules\LMS\Assessment\Repositories;

use App\Modules\LMS\Assessment\Entities\AnswerSheet;
use App\Repositories\BaseRepository;

class AnswerSheetRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'quiz_id' => '=',
		'status' => 'in',
		'is_time_up' => 'like',
		'started_at' => 'like',
		'modified_at' => 'like',
	];

    public function model()
    {
        return AnswerSheet::class;
    }
}
