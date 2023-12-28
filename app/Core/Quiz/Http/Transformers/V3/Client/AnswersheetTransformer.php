<?php

namespace App\Core\Quiz\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Core\Quiz\Http\Transformers\V3\Client\QuizTransformer;
use App\Core\Quiz\Http\Transformers\V3\Client\AnswerTransformer;

class AnswersheetTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'user',
		'corrector',
		'quiz',
		'answers',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'quiz_id',
		'user_id',
		'status',
		'is_time_up',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'quiz_id',
		'user_id',
		'status',
		'is_time_up',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'quiz_id',
		'user_id',
		'status',
		'is_time_up',
	];*/

    public function includeUser(Answersheet $answersheet): Item
    {
        $user = $answersheet->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }
    public function includeCorrector(Answersheet $answersheet): Item
    {
        $corrector = $answersheet->corrector;

        return $this->item($corrector, new UserTransformer($this->request), 'corrector');
    }
    public function includeQuiz(Answersheet $answersheet): Item
    {
        $quiz = $answersheet->quiz;

        return $this->item($quiz, new QuizTransformer($this->request), 'quiz');
    }
    public function includeAnswers(Answersheet $answersheet): Collection
    {
        $answers = $answersheet->answers;

        return $this->collection($answers, new AnswerTransformer($this->request), 'answers');
    }

}
