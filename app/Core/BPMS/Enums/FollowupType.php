<?php

namespace App\Core\BPMS\Enums;

enum FollowupType: string
{
    case Followup = 'followup';
    case Refer = 'refer';
    case Coupon = 'coupon';
    case AutoAction = 'auto_action';
    case Notice = 'notice';

    public function toPersian()
    {
        return match ($this) {
            self::Followup => 'پیگیری',
            self::Refer => 'ارجاع',
            self::Coupon => 'کدتخفیف',
            self::AutoAction => 'ثبت سیستمی',
            self::Notice => 'اطلاع رسانی',
        };
    }

    public function toClass()
    {
        return match ($this) {
          self::Followup => 'si-shuffle-r',
          self::Refer => 'si-user-arrow-bl-r',
          self::Coupon => 'si-procent-circle-r',
          self::AutoAction => 'si-processor',
          self::Notice => 'si-comment-text-r',
        };
    }
}
