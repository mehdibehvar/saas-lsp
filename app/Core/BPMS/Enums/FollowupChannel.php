<?php

namespace App\Core\BPMS\Enums;

enum FollowupChannel: string
{
    case Call = 'call';
    case Whatsapp = 'whatsapp';
    case Telegram = 'telegram';
    case Instagram = 'instagram';
    case Sms = 'sms';
    case Email = 'email';
    case Face2Face = 'face2face';
}
