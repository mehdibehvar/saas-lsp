<?php

namespace App\Core\BPMS\Enums;

enum FollowupType: string
{
    case Followup = 'followup';
    case Refer = 'refer';
    case AutoAction = 'auto_action';

    public function toPersian()
    {
        return match ($this) {
            self::Followup => 'پیگیری',
            self::Refer => 'ارجاع',
            self::AutoAction => 'ثبت سیستمی',
        };
    }
}
