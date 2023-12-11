<?php

namespace App\Core\Notify\Enums;

enum NotificationTemplateType: int
{
    case LOCAL = 0;

    case ONLINE = 1;
}
