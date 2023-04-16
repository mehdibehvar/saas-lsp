<?php


namespace App\Modules\Messenger\Conversation\Enums;

enum ConversationUserStatus: int
{
    case Block = 0;

    case Active = 1;
}
