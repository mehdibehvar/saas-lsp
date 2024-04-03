<?php

namespace App\Core\Quiz\Services\Types;

use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Exceptions\QuizExceptions;

class MultiChoiceAnswer implements AnswerContract
{
    public function validate(Question $question, mixed $answer): bool
    {
        $answer = array_map('intval', $answer);

        if (! isset($question->payload['options']) || ! empty(array_diff($answer, array_keys($question->payload['options'])))) {
            throw QuizExceptions::invalidChoiceOption();
        }

        return true;
    }

    public function normalizeAnswer(mixed $answer): array
    {
        if (is_array($answer)) {
            return array_map('intval', $answer);
        }

        return [intval($answer)];
    }

    public function action(Answer $answer, mixed $data): void
    {
    }
}