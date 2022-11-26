<?php

namespace Core\ActionLog\Enums;

enum ActionLog: string
{
    case LIKE = 'like';
    case RATE = 'rate';
    case BOOKMARK = 'bookmark';
    case LOGIN = 'login';
}
