<?php

namespace App\Core\Quiz\Services\Types;

use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Exceptions\QuizExceptions;

class LikertAnswer implements AnswerContract
{
    public function validate(Question $question, mixed $answer): bool
    {
        $maxRange = $question->payload['max_range'];

        if ($answer > $maxRange || $answer < 1) {
            throw QuizExceptions::invalidLikertRange();
        }

        return true;
    }

    public function normalizeAnswer(mixed $answer): array
    {
        return [intval($answer)];
    }

    public function action(Answer $answer, mixed $data): void
    {
    }
}