<?php

namespace Modules\Support\Enums;

use Modules\Support\Entities\Casts\QuestionStatusCast;

enum TopicStatus: int
{
    case OPENED = 1;

    case OWNER_REPLIED = 2;

    case OTHERS_REPLIED = 3;

    case CLOSED = 4;

    case RESOLVED = 5;

    public function is($value)
    {
        return $this == $value;
    }

    public function isNot($value)
    {
        return ! $this->is($value);
    }

    public function toPersian(): string
    {
        return match ($this) {
            self::OPENED => 'باز شده',
            self::OWNER_REPLIED => 'پاسخ سوال کننده',
            self::OTHERS_REPLIED => 'پاسخ داده شده',
            self::CLOSED => 'بسته شده',
            self::RESOLVED => 'حل شده',
        };
    }

    public function toIcon(): string
    {
        return match ($this) {
            self::OPENED => "<i class='fas open'></i>",
            self::OWNER_REPLIED => "<i class='fas fa-hourglass-start'></i>",
            self::OTHERS_REPLIED => "<i class='fas envelope'></i>",
            self::CLOSED => "<i class='fas fa-folder'></i>",
            self::RESOLVED => "<i class='fas fa-check'></i>",
        };
    }

    public function toCssClass(): string
    {
        return match ($this) {
            self::OPENED => 'opened',
            self::OWNER_REPLIED => 'user-replied',
            self::OTHERS_REPLIED => 'replied',
            self::CLOSED => 'closed',
            self::RESOLVED => 'resolved',
        };
    }
}
