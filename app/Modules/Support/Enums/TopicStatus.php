<?php

namespace App\Modules\Support\Enums;

enum TopicStatus: int
{
    case OPENED = 1;
    case OWNER_REPLIED = 2;
    case OTHERS_REPLIED = 3;
    case CLOSED = 4;
    case RESOLVED = 5;

    public function isResolved(): bool
    {
        return $this == self::RESOLVED;
    }

    public function isOpened(): bool
    {
        return $this == self::OPENED;
    }

    public function isClosed(): bool
    {
        return $this == self::CLOSED;
    }

    public function isOwnerReplied(): bool
    {
        return $this == self::OWNER_REPLIED;
    }

    public function isOtherReplied(): bool
    {
        return $this == self::OTHERS_REPLIED;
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
        return 'badge-'.$this->color().'-light';
    }

    public function background()
    {
        return match ($this) {
            self::OPENED => 'rgba(230, 232, 234, 1)',
            self::OWNER_REPLIED => 'rgba(255, 246, 233, 1)',
            self::OTHERS_REPLIED => 'rgba(231, 241, 253, 1)',
            self::CLOSED => 'rgba(255, 238, 238, 1)',
            self::RESOLVED => 'rgba(234, 249, 243, 1)',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::OPENED => 'secondary',
            self::OWNER_REPLIED => 'warning',
            self::OTHERS_REPLIED => 'primary',
            self::CLOSED => 'danger',
            self::RESOLVED => 'success',
        };
    }
}
