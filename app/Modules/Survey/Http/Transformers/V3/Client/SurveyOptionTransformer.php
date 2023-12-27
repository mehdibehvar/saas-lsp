<?php

namespace App\Modules\Survey\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Survey\Entities\SurveyOption;
use App\Modules\Survey\Http\Transformers\V3\Client\SurveyTransformer;

class SurveyOptionTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'survey',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'survey_id',
		'survey_item_id',
		'title',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'survey_id',
		'survey_item_id',
		'title',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'survey_id',
		'survey_item_id',
		'title',
	];*/

    public function includeSurvey(SurveyOption $surveyOption): Item
    {
        $survey = $surveyOption->survey;

        return $this->item($survey, new SurveyTransformer($this->request), 'survey');
    }

}
