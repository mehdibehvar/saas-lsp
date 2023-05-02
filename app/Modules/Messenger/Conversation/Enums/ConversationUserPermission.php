<?php

namespace App\Modules\Messenger\Conversation\Enums;
enum ConversationUserPermission: string
{
    case All = '*';

    case WriteBlock = 'write-block';
    case ReadBlock = 'read-block';
}
