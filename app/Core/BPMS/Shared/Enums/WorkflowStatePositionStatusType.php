<?php

namespace App\Core\BPMS\Shared\Enums;

enum WorkflowStatePositionStatusType: int
{
    case START = 1;
    case MIDDLE = 2;
    case FINAL_FAILED = 3;
    case FINAL_SUCCESS = 4;
    case FINAL_CLOSED = 5;

    public function toPersian(): string
    {
        return match ($this){
            self::START => 'شروع',
            self::MIDDLE => 'میانی',
            self::FINAL_FAILED => 'پایان ناموفق',
            self::FINAL_SUCCESS => 'پایان موفق',
            self::FINAL_CLOSED => 'پایان بسته شده',
        };
    }
}
