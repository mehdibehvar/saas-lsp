<?php

namespace App\Modules\LMS\Assessment\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\LMS\Assessment\Entities\AnswerSheet;
use App\Modules\LMS\Assessment\Http\Transformers\V3\Client\QuestionTransformer;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductItemTransformer;

class AnswerSheetTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'questions',
		'user',
		'quiz',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'quiz_id',
		'status',
		'is_time_up',
		'started_at',
		'modified_at',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'quiz_id',
		'status',
		'is_time_up',
		'started_at',
		'modified_at',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'quiz_id',
		'status',
		'is_time_up',
		'started_at',
		'modified_at',
	];*/

    public function includeQuestions(AnswerSheet $answerSheet): Collection
    {
        $questions = $answerSheet->questions;

        return $this->collection($questions, new QuestionTransformer($this->request), 'questions');
    }
    public function includeUser(AnswerSheet $answerSheet): Item
    {
        $user = $answerSheet->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }
    public function includeQuiz(AnswerSheet $answerSheet): Item
    {
        $quiz = $answerSheet->quiz;

        return $this->item($quiz, new ProductItemTransformer($this->request), 'quiz');
    }

}
