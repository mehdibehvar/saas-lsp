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
    case Request    = 'request';
    case Retargeting    = 'retargeting';

    public function toPersian(): string
    {
        return match ($this) {
            self::Followup    => 'پیگیری',
            self::Refer       => 'ارجاع',
            self::Coupon      => 'کدتخفیف',
            self::AutoAction  => 'ثبت سیستمی',
            self::Notice      => 'ارسال پیام',
            self::TaskChanges => 'بروزرسانی',
            self::Dispatch    => 'توزیع',
            self::Request    => 'درخواست',
            self::Retargeting => 'هدف‌گیری مجدد',
        };
    }

    public function toClass(): string
    {
        return match ($this) {
            self::Followup    => 'si-call-calling-r',
            self::Refer       => 'si-user-arrow-tr-r',
            self::Coupon      => 'si-procent-circle-r',
            self::AutoAction  => 'si-processor-r',
            self::Notice      => 'si-comment-text-r',
            self::TaskChanges => 'si-server-r',
            self::Dispatch    => 'si-user-alert-r',
            self::Request     => 'si-user-arrow-bl-r',
            self::Retargeting => 'si-replay-r',
        };
    }

    public static function getCriticalFollowupTypes(): array
    {
        return [
            FollowupType::Followup,
            FollowupType::Coupon,
            FollowupType::Notice
        ];
    }

    public function isFollowup(): bool
    {
        return self::Followup === $this;
    }

    public function isRefer(): bool
    {
        return self::Refer === $this;
    }

    public function isCoupon(): bool
    {
        return self::Coupon === $this;
    }

    public function isNotice(): bool
    {
        return self::Notice === $this;
    }

    public function isTaskChanges(): bool
    {
        return self::TaskChanges === $this;
    }

    public function isAutoAction(): bool
    {
        return self::AutoAction === $this;
    }
}
