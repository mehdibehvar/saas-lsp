<?php

namespace Modules\BPM\Enums;

enum SubTaskType: int
{
    case CALL = 1;
    case SMS = 2;
    case MEETING = 3;
    case INSTAGRAM = 4;
    case WHATSAPP = 5;
    case TELEGRAM = 6;
    case LINKEDIN = 7;
    case ONSITE = 8;

    public static function list(): array
    {
        return [
            self::CALL->value => 'تماس',
            self::SMS->value => 'پیامک',
            self::MEETING->value => 'جلسه',
            self::INSTAGRAM->value => 'اینستاگرام',
            self::WHATSAPP->value => 'واتساپ',
            self::TELEGRAM->value => 'تلگرام',
            self::LINKEDIN->value => 'لینکدین',
            self::ONSITE->value => 'سایت',
        ];
    }

    public function toPersian(): string
    {
        return match ($this) {
            self::CALL => 'تماس',
            self::SMS => 'پیامک',
            self::MEETING => 'جلسه',
            self::INSTAGRAM => 'اینستاگرام',
            self::WHATSAPP => 'واتساپ',
            self::TELEGRAM => 'تلگرام',
            self::LINKEDIN => 'لینکدین',
            self::ONSITE => 'سایت',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::CALL => "<i class='fas fa-phone'></i>",
            self::SMS => "<i class='fas fa-sms'></i>",
            self::MEETING => "<i class='fas fa-handshake-alt'></i>",
            self::INSTAGRAM => "<i class='fab fa-instagram'></i>",
            self::WHATSAPP => "<i class='fab fa-whatsapp'></i>",
            self::TELEGRAM => "<i class='fab fa-telegram'></i>",
            self::LINKEDIN => "<i class='fab fa-linkedin'></i>",
            self::ONSITE => "<i class='fas fa-globe'></i>",
        };
    }
}
