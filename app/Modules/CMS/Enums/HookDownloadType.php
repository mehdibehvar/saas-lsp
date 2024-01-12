<?php

namespace App\Modules\CMS\Enums;

enum HookDownloadType: string
{
    case Sendable = 'sendable';
    case Showable = 'showable';

    public function toPersian(): string
    {
        return match($this){
            self::Showable => 'نمایشی',
            self::Sendable => 'ارسالی',
        };
    }

    public function checkedInHtmlTag(): bool
    {
        return $this == self::Sendable;
    }
}
