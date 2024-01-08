<?php

namespace App\Modules\Survey\Repositories;

use App\Modules\Survey\Entities\SurveyAnswersheet;
use App\Repositories\BaseRepository;

class SurveyAnswersheetRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'survey_id' => '=',
		'answers' => 'like',
		'status' => 'in',
	];

    public function model()
    {
        return SurveyAnswersheet::class;
    }
}
