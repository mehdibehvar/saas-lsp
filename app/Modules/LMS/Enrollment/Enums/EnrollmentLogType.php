<?php

namespace App\Modules\LMS\Enrollment\Enums;

enum EnrollmentLogType: string
{
    case Visited = 'visited';
    case Played = 'played';
    case Completed = 'completed';

    public function resumeConditionField(): string
    {
        return match ($this) {
            self::Completed => 'completed_at',
            self::Visited => 'last_visited_at',
        };
    }

    public function resumeOrderField(): string
    {
        return match ($this) {
            self::Completed => 'lms_product_items.order',
            self::Visited => 'lms_enrollment_logs.last_visited_at',
        };
    }
}
