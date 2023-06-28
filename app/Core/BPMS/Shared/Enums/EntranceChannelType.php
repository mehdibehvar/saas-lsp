<?php

namespace App\Core\BPMS\Shared\Enums;

enum EntranceChannelType: int
{
    case Call = 1;
    case Sms = 2;
    case Meeting = 3;
    case Instagram = 4;
    case Whatsapp = 5;
    case Telegram = 6;
    case Linkedin = 7;
    case Onsite = 8;
    case Website = 9;

    public static function list(): array
    {
        return [
            self::Call->value => 'تماس',
            self::Sms->value => 'پیامک',
            self::Meeting->value => 'جلسه',
            self::Instagram->value => 'اینستاگرام',
            self::Whatsapp->value => 'واتساپ',
            self::Telegram->value => 'تلگرام',
            self::Linkedin->value => 'لینکدین',
            self::Onsite->value => 'حضوری',
            self::Website->value => 'سایت',
        ];
    }

    public function toPersian(): string
    {
        return match ($this) {
            self::Call => 'تماس',
            self::Sms => 'پیامک',
            self::Meeting => 'جلسه',
            self::Instagram => 'اینستاگرام',
            self::Whatsapp => 'واتساپ',
            self::Telegram => 'تلگرام',
            self::Linkedin => 'لینکدین',
            self::Onsite => 'حضوری',
            self::Website => 'سایت',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Call => "<i class='fas fa-phone'></i>",
            self::Sms => "<i class='fas fa-sms'></i>",
            self::Meeting => "<i class='fas fa-handshake-alt'></i>",
            self::Instagram => "<i class='fab fa-instagram'></i>",
            self::Whatsapp => "<i class='fab fa-whatsapp'></i>",
            self::Telegram => "<i class='fab fa-telegram'></i>",
            self::Linkedin => "<i class='fab fa-linkedin'></i>",
            self::Onsite => "<i class='fas fa-globe'></i>",
        };
    }
}
