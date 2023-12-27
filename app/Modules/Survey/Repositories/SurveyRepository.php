<?php

namespace App\Modules\Survey\Repositories;

use App\Modules\Survey\Entities\Survey;
use Prettus\Repository\Eloquent\BaseRepository;

class SurveyRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'type' => 'in',
		'slug' => 'like',
		'title' => 'like',
		'content' => 'like',
		'status' => 'in',
		'show_type' => 'in',
		'required_login' => 'like',
		'auto_correct' => 'like',
		'is_one_time_submission' => 'like',
	];

    public function model()
    {
        return Survey::class;
    }
}
