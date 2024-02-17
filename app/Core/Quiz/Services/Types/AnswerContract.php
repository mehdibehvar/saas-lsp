<?php

namespace App\Core\Quiz\Services\Types;

use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Question;

interface AnswerContract
{
    public function validate(Question $question, mixed $answer): bool;

    public function normalizeAnswer(mixed $answer): ?string;

    public function action(Answer $answer, mixed $data): void;
}