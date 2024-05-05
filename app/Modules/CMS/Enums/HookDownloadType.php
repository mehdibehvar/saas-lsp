<?php

namespace App\Modules\CMS\Enums;

enum HookDownloadType: string
{
    case Sendable = 'sendable';
    case Showable = 'showable';
    case Displayable = 'displayable';

    public function toPersian(): string
    {
        return match($this){
            self::Showable => 'دانلود سریع بدون ارسال لینک',
            self::Sendable => 'ارسال به ایمیل / موبایل کاربر',
            self::Displayable=> 'نمایش فایل قلاب'
        };
    }

    public function checkedInHtmlTag(): bool
    {
        return $this == self::Sendable;
    }
}
