<?php

namespace App\Modules\LMS\Assessment\StepsHandler\Contracts;

interface HasActionInterface
{
    public function getStatusActionData(): StepsDTOInterface;
}
