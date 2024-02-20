<?php

namespace App\Core\Quiz\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Http\Transformers\V3\Client\QuestionTransformer;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Core\Quiz\Http\Transformers\V3\Client\QuizTransformer;
use App\Core\Quiz\Http\Transformers\V3\Client\AnswersheetTransformer;
use App\Core\Quiz\Http\Transformers\V3\Client\AnswerLogTransformer;

class AnswerTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'question',
		'user',
		'quiz',
		'answersheet',
		'logs',
	];

    protected array $defaultIncludes = [
        'user'
    ];

    protected array $defaultWithCounts = [
        'reactions'
    ];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'user_id',
		'quiz_id',
		'answersheet_id',
		'question_id',
		'answer',
		'status',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'user_id',
		'quiz_id',
		'answersheet_id',
		'question_id',
		'answer',
		'status',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'user_id',
		'quiz_id',
		'answersheet_id',
		'question_id',
		'answer',
		'status',
	];*/

    public function includeQuestion(Answer $answer): Item
    {
        $question = $answer->question;

        return $this->item($question, new QuestionTransformer($this->request), 'question');
    }

    public function includeUser(Answer $answer): Item
    {
        $user = $answer->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }

    public function includeQuiz(Answer $answer): Item
    {
        $quiz = $answer->quiz;

        return $this->item($quiz, new QuizTransformer($this->request), 'quiz');
    }

    public function includeAnswersheet(Answer $answer): Item
    {
        $answersheet = $answer->answersheet;

        return $this->item($answersheet, new AnswersheetTransformer($this->request), 'answersheet');
    }

    public function includeLogs(Answer $answer): Collection
    {
        $logs = $answer->logs;

        return $this->collection($logs, new AnswerLogTransformer($this->request), 'logs');
    }

}
