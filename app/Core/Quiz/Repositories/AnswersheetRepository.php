<?php

namespace App\Core\Quiz\Repositories;

use App\Core\Quiz\Entities\Answersheet;
use App\Repositories\BaseRepository;

class AnswersheetRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'quiz_id' => '=',
		'user_id' => '=',
		'status' => 'in',
		'is_time_up' => 'like',
        'ends_at' => '='
	];

    public function model()
    {
        return Answersheet::class;
    }
}
