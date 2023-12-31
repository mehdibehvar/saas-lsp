<?php

namespace App\Modules\Survey\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Survey\Entities\Survey;
use App\Modules\Survey\Http\Transformers\V3\Client\SurveyItemTransformer;
use App\Modules\Survey\Http\Transformers\V3\Client\SurveyAnswersheetTransformer;
use App\Modules\Survey\Http\Transformers\V3\Client\CandidateTransformer;

class SurveyTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'items',
		'itemsByScore',
		'itemsByCandidate',
		'answersheets',
		'candidates',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'type',
		'slug',
		'title',
		'content',
		'status',
		'show_type',
		'required_login',
		'auto_correct',
		'is_one_time_submission',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'type',
		'slug',
		'title',
		'content',
		'status',
		'show_type',
		'required_login',
		'auto_correct',
		'is_one_time_submission',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'type',
		'slug',
		'title',
		'content',
		'status',
		'show_type',
		'required_login',
		'auto_correct',
		'is_one_time_submission',
	];*/

    public function includeItems(Survey $survey): Collection
    {
        $items = $survey->items;

        return $this->collection($items, new SurveyItemTransformer($this->request), 'items');
    }
    public function includeItemsByScore(Survey $survey): Collection
    {
        $itemsByScore = $survey->itemsByScore;

        return $this->collection($itemsByScore, new SurveyItemTransformer($this->request), 'itemsByScore');
    }
    public function includeItemsByCandidate(Survey $survey): Collection
    {
        $itemsByCandidate = $survey->itemsByCandidate;

        return $this->collection($itemsByCandidate, new SurveyItemTransformer($this->request), 'itemsByCandidate');
    }
    public function includeAnswersheets(Survey $survey): Collection
    {
        $answersheets = $survey->answersheets;

        return $this->collection($answersheets, new SurveyAnswersheetTransformer($this->request), 'answersheets');
    }
    public function includeCandidates(Survey $survey): Collection
    {
        $candidates = $survey->candidates;

        return $this->collection($candidates, new CandidateTransformer($this->request), 'candidates');
    }

}
