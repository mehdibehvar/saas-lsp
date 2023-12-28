<?php

namespace App\Core\Quiz\Repositories;

use App\Core\Quiz\Entities\Answersheet;
use Prettus\Repository\Eloquent\BaseRepository;

class AnswersheetRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'quiz_id' => '=',
		'user_id' => '=',
		'status' => 'in',
		'is_time_up' => 'like',
	];

    public function model()
    {
        return Answersheet::class;
    }
}
