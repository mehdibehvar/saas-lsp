<?php

namespace App\Core\Quiz\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Http\Transformers\V3\Client\QuizTransformer;
use App\Core\Quiz\Http\Transformers\V3\Client\AnswerTransformer;
use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;

class QuestionTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'quiz',
		'answers',
		'attachments',
        'currentUserAnswer'
	];

    protected array $defaultIncludes = [
        'attachments'
    ];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'quiz_id',
		'max_point',
		'is_survey',
		'do_shared',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'quiz_id',
		'max_point',
		'is_survey',
		'do_shared',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'quiz_id',
		'max_point',
		'is_survey',
		'do_shared',
	];*/

    public function includeQuiz(Question $question): Item
    {
        $quiz = $question->quiz;

        return $this->item($quiz, new QuizTransformer($this->request), 'quiz');
    }

    public function includeAnswers(Question $question): Collection
    {
        $answers = $question->answers;

        return $this->collection($answers, new AnswerTransformer($this->request), 'answers');
    }

    public function includeCurrentUserAnswer(Question $question): ?Item
    {
        $answers = $question->currentUserAnswer;
        if (!$answers) {
            return null;
        }

        return $this->item($answers, new AnswerTransformer($this->request), 'currentUserAnswer');
    }

    public function includeAttachments(Question $question): Collection
    {
        $attachments = $question->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

}
