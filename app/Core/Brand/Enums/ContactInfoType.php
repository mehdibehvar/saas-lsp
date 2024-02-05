<?php

namespace App\Core\Brand\Enums;

enum ContactInfoType: int
{
    case Website = 1;
    case Instagram = 2;
    case Telegram = 3;
    case X = 4;
    case Twitch = 5;
    case Youtube = 6;
    case LinkedIn = 7;
    case Reddit = 8;
    case TikTok = 9;
    case Facebook = 10;
    case Pinterest = 11;
    case Medium = 12;

    case Whatsapp = 13;
    case Email = 14;
    case Mobile = 15;
    case TelephoneNumber = 16;
    case Address = 17;
}
