<?php

namespace Modules\User\Enums;

enum UserRequestStatus: int
{
    case PENDING = 1;
    case REJECTED = 2;
    case ACCEPTED = 3;

    public function toPersian(): string
    {
        return match ($this) {
            UserRequestStatus::PENDING => 'منتظر بررسی',
            UserRequestStatus::REJECTED => 'رد شده',
            UserRequestStatus::ACCEPTED => 'موافقت شده',
        };
    }

    public function cssClasses(): string
    {
        return match ($this) {
            UserRequestStatus::PENDING => 'text-primary',
            UserRequestStatus::REJECTED => 'text-danger',
            UserRequestStatus::ACCEPTED => 'text-success',
        };
    }
}
