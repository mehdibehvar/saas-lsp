<?php

namespace App\Core\Quiz\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Quiz\Entities\Quiz;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Core\Quiz\Http\Transformers\V3\Client\QuizTransformer;
use App\Core\Quiz\Http\Transformers\V3\Client\QuestionTransformer;
use App\Core\Quiz\Http\Transformers\V3\Client\AnswersheetTransformer;

class QuizTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'creator',
		'entity',
		'questions',
		'answersheets',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'created_by',
		'entity_type',
		'type',
		'is_wrapper',
		'is_active',
		'passing_percent',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'created_by',
		'entity_type',
		'type',
		'is_wrapper',
		'is_active',
		'passing_percent',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'created_by',
		'entity_type',
		'type',
		'is_wrapper',
		'is_active',
		'passing_percent',
	];*/

    public function includeCreator(Quiz $quiz): Item
    {
        $creator = $quiz->creator;

        return $this->item($creator, new UserTransformer($this->request), 'creator');
    }
    public function includeEntity(Quiz $quiz): Item
    {
        $entity = $quiz->entity;

        return $this->item($entity, new QuizTransformer($this->request), 'entity');
    }
    public function includeQuestions(Quiz $quiz): Collection
    {
        $questions = $quiz->questions;

        return $this->collection($questions, new QuestionTransformer($this->request), 'questions');
    }
    public function includeAnswersheets(Quiz $quiz): Collection
    {
        $answersheets = $quiz->answersheets;

        return $this->collection($answersheets, new AnswersheetTransformer($this->request), 'answersheets');
    }

}
