<?php

namespace App\Modules\LMS\Assessment\StepsHandler\Contracts;

interface HasAnswerInterface
{
    public function answer(): bool;
}
