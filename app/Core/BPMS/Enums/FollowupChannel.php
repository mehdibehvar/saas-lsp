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

    public function toNotificationChannel()
    {
        return match ($this) {
            self::Call, self::Whatsapp, self::Face2Face, self::Instagram => 'unknown',
            self::Sms => 'sms',
            self::Email => 'mail',
            self::Telegram => 'telegram',
        };
    }

    public function toIcon()
    {
        return match ($this) {
            self::Call => 'si-call-calling-r',
            self::Whatsapp => 'si-whatsapp',
            self::Telegram => 'si-telegram',
            self::Instagram => 'si-instagram',
            self::Sms => 'si-comment-text-r',
            self::Email => 'si-email-r',
            self::Face2Face => 'si-users',
        };
    }

    public function toPersian()
    {
        return match ($this) {
            self::Call => 'تماس تلفنی',
            self::Whatsapp => 'واتساپ',
            self::Telegram => 'تلگرام',
            self::Instagram => 'اینستاگرام',
            self::Sms => 'پیامک',
            self::Email => 'ایمیل',
            self::Face2Face => 'چهره به چهره',
        };
    }
}
