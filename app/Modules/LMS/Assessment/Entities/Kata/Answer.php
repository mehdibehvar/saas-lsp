<?php

namespace App\Modules\LMS\Assessment\Entities\Kata;

use Carbon\Carbon;

class Answer
{
    private string $answer;
    private Carbon $answeredAt;
    private bool $isCorrect;

    public function __construct(string $answer, Carbon $answeredAt, bool $isCorrect)
    {
        $this->answer = $answer;
        $this->answeredAt = $answeredAt;
        $this->isCorrect = $isCorrect;
    }

    public function getAnswer(): string
    {
        return $this->answer;
    }

    public function getAnsweredAt(): Carbon
    {
        return $this->answeredAt;
    }

    public function isCorrect(): bool
    {
        return $this->isCorrect;
    }
}
