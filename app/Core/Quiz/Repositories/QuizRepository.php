<?php

namespace App\Core\Quiz\Repositories;

use App\Core\Quiz\Entities\Quiz;
use Prettus\Repository\Eloquent\BaseRepository;

class QuizRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'created_by' => '=',
		'entity_type' => 'like',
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
