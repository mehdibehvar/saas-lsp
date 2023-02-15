<?php

namespace App\Modules\LMS\Assessment\Entities\Kata;

final class Questions
{
    public function __construct(
        private readonly int    $id,
        private readonly string $question,
        private readonly string $correctAnswer,
        private readonly string $difficultyLevel,
        private readonly int    $xp
    )
    {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getQuestion(): string
    {
        return $this->question;
    }

    public function getCorrectAnswer(): string
    {
        return $this->correctAnswer;
    }

    public function getDifficultyLevel(): string
    {
        return $this->difficultyLevel;
    }

    public function getXp(): int
    {
        return $this->xp;
    }
}
