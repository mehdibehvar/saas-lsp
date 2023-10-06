<?php

namespace App\Core\BPMS\Enums;

enum FollowupType: string
{
    case Followup = 'followup';
    case Refer = 'refer';
    case Coupon = 'coupon';
    case AutoAction = 'auto_action';
    case Notice = 'notice';
    case TaskChanges = 'task_changes';

    public function toPersian()
    {
        return match ($this) {
            self::Followup => 'پیگیری',
            self::Refer => 'ارجاع',
            self::Coupon => 'کدتخفیف',
            self::AutoAction => 'ثبت سیستمی',
            self::Notice => 'ارسال پیام',
            self::TaskChanges => 'بروزرسانی',
        };
    }

    public function toClass()
    {
        return match ($this) {
          self::Followup => 'si-call-calling-r',
          self::Refer => 'si-user-arrow-tr-r',
          self::Coupon => 'si-procent-circle-r',
          self::AutoAction => 'si-processor-r',
          self::Notice => 'si-comment-text-r',
          self::TaskChanges => 'si-server-r',
        };
    }

    public function isNotice()
    {
        return $this == self::Notice;
    }

    public function isTaskChanges()
    {
        return $this == self::TaskChanges;
    }

    public function isRefer()
    {
        return $this == self::Refer;
    }
}
