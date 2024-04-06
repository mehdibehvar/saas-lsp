<?php

namespace App\Core\Quiz\Repositories;

use App\Core\Quiz\Entities\Quiz;
use App\Repositories\BaseRepository;

class QuizRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'created_by' => '=',
		'entity_type' => '=',
		'entity_id' => '=',
		'type' => 'in',
		'is_wrapper' => 'like',
		'is_active' => 'like',
		'passing_percent' => 'like',
	];

    public function model()
    {
        return Quiz::class;
    }
}
