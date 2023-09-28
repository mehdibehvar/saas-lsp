<?php

namespace App\Modules\LMS\Assessment\StepsHandler\Contracts;

interface HasResultInterface
{
    public function getStatusResultData(): StepsDTOInterface;
}
