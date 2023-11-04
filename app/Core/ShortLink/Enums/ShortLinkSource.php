<?php

namespace App\Core\ShortLink\Enums;

enum ShortLinkSource: string
{
    case Insta = 'insta';
    case Telegram = 'telegram';
    case Whatsapp = 'whatsapp';
    case Linkedin = 'linkedin';
    case Sms = 'sms';
    case Email = 'email';
    case Eita = 'eita';
    case Bale = 'bale';
    case App = 'app';

    public static function find(?string $value): ?self
    {
        if (is_null($value)) {
            return null;
        }

        return self::from($value);
    }

    public function toPersian()
    {
        return match ($this) {
            self::Insta => 'اینستا',
            self::Telegram => 'تلگرام',
            self::Whatsapp => 'واتس‌آپ',
            self::Linkedin => 'لینکدین',
            self::Email => 'ایمیل',
            self::Sms => 'اس ام اس',
            self::Eita => 'ایتا',
            self::Bale => 'بله',
            self::App => 'app',
        };
    }

    public function getIconStyle()
    {
        return match ($this) {
            self::Insta => '--gradient: linear-gradient(115deg, rgb(249, 206, 52), rgb(238, 42, 123), rgb(98, 40, 215));',
            self::Telegram => 'color: #129aeb;',
            self::Whatsapp => 'color: var(--success);',
            self::Linkedin => 'color: #1469c7',
            self::Email => 'color: var(--secondary-60);',
            self::Sms => 'color: #ebab12;',
            self::Eita => 'color: #e87800',
            self::Bale => '--gradient: linear-gradient(45deg,#2e2968,#37587e,#3c9c97,#3ea398,#49caa9,#42e4ad)',
            self::App => 'color: var(--primary);',
        };
    }

    public function getIconClass()
    {
        return match ($this) {
            self::Insta => 'si-instagram text-gradient',
            self::Telegram => 'si-telegram',
            self::Whatsapp => 'si-whatsapp',
            self::Linkedin => 'si-linkedin-in',
            self::Email => 'si-email',
            self::Sms => 'si-comment-text',
            self::Eita => 'si-info-r eita',
            self::Bale => 'si-info-r text-gradient',
            self::App => 'si-info-r app',
        };
    }
}
