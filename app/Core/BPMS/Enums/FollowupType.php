<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\BPMS\Enums;

enum FollowupType: string
{
    case Followup    = 'followup';
    case Refer       = 'refer';
    case Coupon      = 'coupon';
    case AutoAction  = 'auto_action';
    case Notice      = 'notice';
    case TaskChanges = 'task_changes';
    case Dispatch    = 'dispatch';

    public function toPersian()
    {
        return match ($this) {
            self::Followup    => 'پیگیری',
            self::Refer       => 'ارجاع',
            self::Coupon      => 'کدتخفیف',
            self::AutoAction  => 'ثبت سیستمی',
            self::Notice      => 'ارسال پیام',
            self::TaskChanges => 'بروزرسانی',
            self::Dispatch    => 'توزیع',
        };
    }

    public function toClass()
    {
        return match ($this) {
            self::Followup    => 'si-call-calling-r',
            self::Refer       => 'si-user-arrow-tr-r',
            self::Coupon      => 'si-procent-circle-r',
            self::AutoAction  => 'si-processor-r',
            self::Notice      => 'si-comment-text-r',
            self::TaskChanges => 'si-server-r',
            self::Dispatch    => 'si-user-alert-r',
        };
    }

    public function isNotice()
    {
        return self::Notice === $this;
    }

    public function isTaskChanges()
    {
        return self::TaskChanges === $this;
    }

    public function isRefer()
    {
        return self::Refer === $this;
    }

    public function isAutoAction()
    {
        return self::AutoAction === $this;
    }
}
