<?php

namespace App\Core\AutoAction\Enums;

enum AutoActionType: string
{
    case Notification = 'notification';
    case Custom = 'custom';
}
