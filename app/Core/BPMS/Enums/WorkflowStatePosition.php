<?php

namespace App\Core\BPMS\Enums;

enum WorkflowStatePosition: string
{
    case Start = 'start';
    case Middle = 'middle';
    case FinalSuccess = 'final-success';
    case FinalFailed = 'final-failed';
}
