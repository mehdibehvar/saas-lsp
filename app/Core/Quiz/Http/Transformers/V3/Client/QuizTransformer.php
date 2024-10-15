<?php

namespace App\Core\Quiz\Http\Transformers\V3\Client;

use App\Core\Persona\Http\Transformers\V3\Client\PersonaTransformer;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductItemTransformer;
use App\Transformers\BaseTransformer;
use App\Transformers\DurationTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Quiz\Entities\Quiz;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use League\Fractal\Resource\NullResource;

class QuizTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'creator',
        'entity',
        'questions',
        'answersheets',
        'currentUserAnswersheet',
    ];

    protected array $fieldsTransformer = [
        'max_duration' => DurationTransformer::class
    ];

    public function includeCreator(Quiz $quiz): Item
    {
        $creator = $quiz->creator;

        return $this->item($creator, new SafeUserTransformer($this->request), 'creator');
    }

    public function includeEntity(Quiz $quiz): Item
    {
        $entity = $quiz->entity;

        if ($quiz->entity_type === 'lms_product_items') {
            $transformer = new ProductItemTransformer($this->request);
        } else {
            $transformer = new PersonaTransformer($this->request);
        }

        return $this->item($entity, $transformer, 'entity');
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

    public function includeCurrentUserAnswersheet(Quiz $quiz): Item|NullResource
    {
        $currentUserAnswersheet = $quiz->currentUserAnswersheet;

        if (! $currentUserAnswersheet) {
            return $this->null();
        }

        return $this->item($currentUserAnswersheet, new AnswersheetTransformer($this->request), 'currentUserAnswersheet');
    }
}
