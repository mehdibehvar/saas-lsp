<?php

namespace App\Modules\Survey\Repositories;

use App\Modules\Survey\Entities\SurveyOption;
use Prettus\Repository\Eloquent\BaseRepository;

class SurveyOptionRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'survey_id' => '=',
		'survey_item_id' => '=',
		'title' => 'like',
	];

    public function model()
    {
        return SurveyOption::class;
    }
}
