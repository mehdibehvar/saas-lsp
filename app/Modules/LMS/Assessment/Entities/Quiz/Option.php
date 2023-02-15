<?php

namespace App\Modules\LMS\Assessment\Entities\Quiz;

final class Option
{
    private string $text;
    private bool $isCorrect;
    private int $id;

    public function __construct(int $id, string $text, bool $isCorrect)
    {
        $this->id = $id;
        $this->text = $text;
        $this->isCorrect = $isCorrect;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getText(): string
    {
        return $this->text;
    }

    public function isCorrect(): bool
    {
        return $this->isCorrect;
    }
}
