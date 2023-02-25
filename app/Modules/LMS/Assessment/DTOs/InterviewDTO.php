<?php

namespace App\Modules\LMS\Assessment\DTOs;

class InterviewDTO
{
    public $type;
    public $message;
    public $earnedXPs;
    public $totalXPs;
    public $answers = [];
    public function __construct()
    {
        $this->type = 'interview';
        $this->message = 'آفرین';
        $this->earnedXPs = 2;
        $this->earnedXPs = 2;
    }

    public function getEarnedXPs(): int
    {
        return $this->earnedXPs;
    }

    public function getTotalXPs()
    {
        return $this->totalXPs;
    }

    public function getAnswers(): array
    {
        return $this->answers;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getType(): string
    {
        return $this->type;
    }
}
