<?php

namespace App\Core\ShortLink\Enums;

enum ShortLinkSource: string
{
    case NoUTM = 'no-utm';
    case Insta = 'insta';
    case Telegram = 'telegram';
    case Sms = 'sms';
    case Email = 'email';
    case Whatsapp = 'whatsapp';

    public function isDefault()
    {
        return $this == self::NoUTM;
    }

    public function toPersian()
    {
        return match ($this) {
            self::NoUTM => 'بدون utm',
            self::Insta => 'اینستا',
            self::Telegram => 'تلگرام',
            self::Email => 'ایمیل',
            self::Sms => 'اس ام اس',
            self::Whatsapp => 'واتس‌آپ',
        };
    }

    public function getIconStyle()
    {
        return match ($this) {
            self::NoUTM => '',
            self::Insta => '--gradient: linear-gradient(115deg, rgb(249, 206, 52), rgb(238, 42, 123), rgb(98, 40, 215));',
            self::Telegram => 'color: #129aeb;',
            self::Email => 'color: var(--secondary-60);',
            self::Sms => 'color: #ebab12;',
            self::Whatsapp => 'color: var(--success);',
        };
    }

    public function getIconClass()
    {
        return match ($this) {
            self::NoUTM => 'si-minus-circle-r',
            self::Insta => 'si-instagram text-gradient',
            self::Telegram => 'si-telegram',
            self::Email => 'si-email',
            self::Sms => 'si-comment-text',
            self::Whatsapp => 'si-whatsapp',
        };
    }
}
