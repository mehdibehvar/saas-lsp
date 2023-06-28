<?php

namespace App\Core\BPMS\Shared\Enums;

enum TaskPriority: int
{
    case EMERGENCY = 0;
    case HIGH = 1;
    case MEDIUM = 2;
    case LOW = 3;

    public function toPersian(): string
    {
        return match ($this) {
            TaskPriority::EMERGENCY => 'اورژانسی',
            TaskPriority::HIGH => 'اولویت زیاد',
            TaskPriority::MEDIUM => 'اولویت متوسط',
            TaskPriority::LOW => 'اولویت پایین',
        };
    }

    public function cssClasses(): string
    {
        return match ($this) {
            TaskPriority::EMERGENCY => 'text-danger',
            TaskPriority::HIGH => 'text-warning',
            TaskPriority::MEDIUM => 'text-primary',
            TaskPriority::LOW => 'text-secondary'
        };
    }
}
