<?php

namespace App\Core\ActionLog\Enums;

enum ActionLogType: string
{
    case LIKE = 'like';
    case RATE = 'rate';
    case BOOKMARK = 'bookmark';
    case LOGIN = 'login';
}
