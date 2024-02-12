<?php

namespace App\Core\Quiz\Services\Types;

use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Exceptions\QuizExceptions;

class RepositoryAnswer implements AnswerContract
{
    public function validate(Question $question, mixed $answer): bool
    {
        $host = parse_url($answer, PHP_URL_HOST);

        if ($question->payload['allowed_repos'] !== $host) {
            throw QuizExceptions::invalidRepositoryHost();
        }

        return true;
    }

    public function normalizeAnswer(mixed $answer): ?string
    {
        return $answer;
    }

    public function action(Answer $answer, mixed $data): void
    {
    }
}