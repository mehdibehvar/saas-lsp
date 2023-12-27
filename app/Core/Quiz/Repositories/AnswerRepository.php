<?php

namespace App\Core\Quiz\Repositories;

use App\Core\Quiz\Entities\Answer;
use Prettus\Repository\Eloquent\BaseRepository;

class AnswerRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'user_id' => '=',
		'quiz_id' => '=',
		'answersheet_id' => '=',
		'question_id' => '=',
		'answer' => 'like',
		'status' => 'in',
	];

    public function model()
    {
        return Answer::class;
    }
}
