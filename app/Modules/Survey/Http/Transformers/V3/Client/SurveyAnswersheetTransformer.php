<?php

namespace App\Modules\Survey\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Survey\Entities\SurveyAnswersheet;
use App\Modules\Survey\Http\Transformers\V3\Client\SurveyTransformer;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;

class SurveyAnswersheetTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'survey',
		'user',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'survey_id',
		'answers',
		'status',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'survey_id',
		'answers',
		'status',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'survey_id',
		'answers',
		'status',
	];*/

    public function includeSurvey(SurveyAnswersheet $surveyAnswersheet): Item
    {
        $survey = $surveyAnswersheet->survey;

        return $this->item($survey, new SurveyTransformer($this->request), 'survey');
    }

    public function includeUser(SurveyAnswersheet $surveyAnswersheet): Item
    {
        $user = $surveyAnswersheet->user;
($user, new SafeUserTransformer(
        return $this->item($user, new UserTransformer($this->request), 'user');
    }

}
