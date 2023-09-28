<?php

namespace App\Modules\LMS\Assessment\StepsHandler\Contracts;

interface StepsInterface
{
    public function getStatusWelcomeData(): StepsDTOInterface;

    public function requiresAjaxCommunication(): bool;
}
