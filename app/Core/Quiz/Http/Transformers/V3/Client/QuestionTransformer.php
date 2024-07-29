<?php

namespace App\Core\Quiz\Http\Transformers\V3\Client;

use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Transformers\BaseTransformer;
use App\Transformers\LongTextTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Quiz\Entities\Question;
use League\Fractal\Resource\NullResource;

class QuestionTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'quiz',
		'answers',
        'media',
        'currentUserAnswer'
	];

    protected array $defaultIncludes = [
        'media'
    ];

    protected array $fieldsTransformer = [
        'question' => LongTextTransformer::class
    ];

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

    public function includeCurrentUserAnswer(Question $question): Item|NullResource
    {
        $answer = $question->currentUserAnswer;
        if (! $answer) {
            return new NullResource();
        }

        return $this->item($answer, new AnswerTransformer($this->request), 'currentUserAnswer');
    }

    public function includeMedia(Question $question): Collection
    {
        $media = $question->relationLoaded('media') ? $question->getRelation('media') : [];

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }

    public function includeMedia(Question $question): Collection
    {
        $media = $question->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }
}
