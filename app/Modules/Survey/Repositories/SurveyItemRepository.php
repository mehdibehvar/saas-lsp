<?php

namespace App\Modules\Survey\Repositories;

use App\Modules\Survey\Entities\SurveyItem;
use Prettus\Repository\Eloquent\BaseRepository;

class SurveyItemRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'title' => 'like',
		'survey_id' => '=',
		'type' => 'in',
		'score' => 'like',
	];

    public function model()
    {
        return SurveyItem::class;
    }
}
