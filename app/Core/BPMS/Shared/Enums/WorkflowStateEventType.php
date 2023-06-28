<?php

namespace App\Core\BPMS\Shared\Enums;

enum WorkflowStateEventType: int
{
    case WhenTaskEntersToTheCurrentState = 1;
    case WhenSubTaskIsCreatedInTheCurrentState = 2;
    case WhenTaskExitsFromTheCurrentState = 3;
    case WhenWaitForMatches = 4;

    public function toPersian()
    {
        return match ($this) {
            self::WhenTaskEntersToTheCurrentState => 'ورود تسک به این مرحله',
            self::WhenSubTaskIsCreatedInTheCurrentState => 'ایجاد subtask در این مرحله',
            self::WhenTaskExitsFromTheCurrentState => 'خروج تسک از این مرحله',
            self::WhenWaitForMatches => 'مچ شدن wait for',
        };
    }
}
