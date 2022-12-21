<?php

namespace Modules\BPM\Enums;

enum WorkflowStateEventType: int
{
    case WhenTaskChangesToTheCurrentState = 1;
    case WhenSubTaskIsCreatedInTheCurrentState = 2;
    case WhenTaskExitsFromTheCurrentState = 3;
    case WhenWaitForMatches = 4;

    public function toPersian()
    {
        return match ($this) {
            self::WhenTaskChangesToTheCurrentState => 'ورود تسک به این مرحله',
            self::WhenSubTaskIsCreatedInTheCurrentState => 'ایجاد subtask در این مرحله',
            self::WhenTaskExitsFromTheCurrentState => 'خروج تسک از این مرحله',
            self::WhenWaitForMatches => 'مچ شدن wait for',
        };
    }
}
