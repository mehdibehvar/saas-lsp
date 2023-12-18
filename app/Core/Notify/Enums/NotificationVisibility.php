<?php

namespace App\Core\Notify\Enums;

enum NotificationVisibility: int
{
    case PUBLIC = 0;

    case PRIVATE = 1;

    public function locale(): array|string
    {
        return match ($this) {
            NotificationVisibility::PUBLIC  => 'عمومی',
            NotificationVisibility::PRIVATE => 'شخصی'
        };
    }
}
