<?php

namespace App\Core\Quiz\Repositories;

use App\Core\Quiz\Entities\Question;
use Prettus\Repository\Eloquent\BaseRepository;

class QuestionRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'quiz_id' => '=',
		'max_point' => 'like',
		'is_survey' => 'like',
		'do_shared' => 'like',
	];

    public function model()
    {
        return Question::class;
    }
}
