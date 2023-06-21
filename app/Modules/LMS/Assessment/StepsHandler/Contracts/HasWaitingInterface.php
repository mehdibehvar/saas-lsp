<?php

namespace App\Modules\LMS\Assessment\StepsHandler\Contracts;

interface HasWaitingInterface
{
    public function getStatusWaitingData(): StepsDTOInterface;
}
