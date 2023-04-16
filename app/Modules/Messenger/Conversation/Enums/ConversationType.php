<?php

namespace App\Modules\Messenger\Conversation\Enums;
enum ConversationType: int
{
    case Group = 0;
    case Private = 1;
    case Channel = 2;
    case Storage = 3;
}
