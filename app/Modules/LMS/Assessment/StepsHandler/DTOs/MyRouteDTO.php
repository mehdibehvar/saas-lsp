<?php

namespace App\Modules\LMS\Assessment\StepsHandler\DTOs;

class MyRouteDTO
{
    private $answerSheet;
    private array $gifts;
    private int $orderInView;
    private int $orderInRoute;
    private bool $stepFinished;

    public function __construct($answerSheet, $gifts, int $orderInView, int $orderInRoute, bool $stepFinished)
    {
        $this->answerSheet = $answerSheet;
        $this->gifts = $gifts;
        $this->orderInView = $orderInView;
        $this->orderInRoute = $orderInRoute;
        $this->stepFinished = $stepFinished;
    }

    public function getMaxXP(): ?int
    {
        return $this->answerSheet->max_xp;
    }

    public function getEarnedXPs(): ?int
    {
        return $this->answerSheet->xp;
    }

    public function getRightAnswersCount(): ?int
    {
        return $this->answerSheet->getRightAnswersCount();
    }

    public function getWrongAnswersCount(): ?int
    {
        return $this->answerSheet->getWrongAnswersCount();
    }

    public function getGifts(): ?array
    {
        return $this->gifts;
    }

    public function getOrderInView(): int
    {
        return $this->orderInView;
    }

    public function getOrderInRoute(): int
    {
        return $this->orderInRoute;
    }

    public function stepFinished(): bool
    {
        return $this->stepFinished;
    }
}
