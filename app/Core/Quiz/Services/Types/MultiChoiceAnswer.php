<?php

namespace App\Core\Quiz\Services\Types;

use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Exceptions\QuizExceptions;

class MultiChoiceAnswer implements AnswerContract
{
    public function validate(Question $question, mixed $answer): bool
    {
        if (! isset($question->payload['options']) || ! in_array($answer, array_keys($question->payload['options']))) {
            throw QuizExceptions::invalidChoiceOption();
        }

        return true;
    }

    public function normalizeAnswer(mixed $answer): array
    {
        return [$answer];
    }

    public function action(Answer $answer, mixed $data): void
    {
    }
}