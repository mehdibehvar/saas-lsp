<?php

namespace Modules\BPM\Enums;

enum WorkflowStatePositionStatusType: int
{
    case START = 1;
    case MIDDLE = 2;
    case FINAL_FAILED = 3;
    case FINAL_SUCCESS = 4;
    case FINAL_CLOSED = 5;
}
