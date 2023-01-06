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
            self::OPENED => "si-folder-open",
            self::OWNER_REPLIED => "si-timer",
            self::OTHERS_REPLIED => "si-email",
            self::CLOSED => "si-folder",
            self::RESOLVED => "si-check-circle",
        };
    }

    public function toClass(): string
    {
        return match ($this) {
            self::OPENED => 'badge-secondary-light',
            self::OWNER_REPLIED => 'badge-warning-light',
            self::OTHERS_REPLIED => 'badge-primary-light',
            self::CLOSED => 'badge-danger-light',
            self::RESOLVED => 'badge-success-light',
        };
    }
}
