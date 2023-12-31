<?php

namespace App\Modules\Survey\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Survey\Entities\SurveyItem;
use App\Modules\Survey\Http\Transformers\V3\Client\SurveyTransformer;
use App\Modules\Survey\Http\Transformers\V3\Client\SurveyOptionTransformer;

class SurveyItemTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'survey',
		'options',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'title',
		'survey_id',
		'type',
		'score',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'title',
		'survey_id',
		'type',
		'score',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'title',
		'survey_id',
		'type',
		'score',
	];*/

    public function includeSurvey(SurveyItem $surveyItem): Item
    {
        $survey = $surveyItem->survey;

        return $this->item($survey, new SurveyTransformer($this->request), 'survey');
    }
    public function includeOptions(SurveyItem $surveyItem): Collection
    {
        $options = $surveyItem->options;

        return $this->collection($options, new SurveyOptionTransformer($this->request), 'options');
    }

}
