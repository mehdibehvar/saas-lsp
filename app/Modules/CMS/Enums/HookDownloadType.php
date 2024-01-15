<?php

namespace App\Modules\CMS\Enums;

enum HookDownloadType: string
{
    case Sendable = 'sendable';
    case Showable = 'showable';

    public function toPersian(): string
    {
        return match($this){
            self::Showable => 'دانلود سریع بدون ارسال لینک',
            self::Sendable => 'ارسال به ایمیل / موبایل کاربر',
        };
    }

    public function checkedInHtmlTag(): bool
    {
        return $this == self::Sendable;
    }
}
