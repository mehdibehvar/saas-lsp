<?php

namespace App\Modules\LMS\Assessment\Entities\Quiz;

final class Answer
{
    public function __construct(private readonly int   $questionId,
                                private readonly array $selectedOptions,
                                private readonly bool  $isCorrect,
                                private readonly int   $xp = 0)
    {
    }

    public function getQuestionId(): int
    {
        return $this->questionId;
    }

    public function getSelectedOptions(): array
    {
        return $this->selectedOptions;
    }

    public function isCorrect(): bool
    {
        return $this->isCorrect;
    }

    public function getXp(): int
    {
        return $this->xp;
    }
}
