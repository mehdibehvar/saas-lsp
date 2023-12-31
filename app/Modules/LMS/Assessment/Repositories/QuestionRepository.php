<?php

namespace App\Modules\LMS\Assessment\Repositories;

use App\Modules\LMS\Assessment\Entities\Question;
use Prettus\Repository\Eloquent\BaseRepository;

class QuestionRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'question' => 'like',
		'options' => 'like',
		'difficulty_level' => 'in',
		'is_active' => 'like',
	];

    public function model()
    {
        return Question::class;
    }
}
