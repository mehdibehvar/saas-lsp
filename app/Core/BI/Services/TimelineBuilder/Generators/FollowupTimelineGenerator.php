<?php

namespace App\Core\BI\Services\TimelineBuilder\Generators;

use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Types\Timeline;
use App\Core\BI\Services\Widgets\CrmTimelineWidget;
use App\Core\BPMS\Enums\WorkflowType;

class FollowupTimelineGenerator
{
    public static function create(Timeline $timeline, $followup): Timeline
    {
        if ($followup->task->workflow->type !== WorkflowType::SALES) {
            return $timeline;
        }
        $timeline->setChannelName(CrmTimelineWidget::ChannelName);
        $timeline->setEventName(CrmTimelineWidget::EventName);

        [$title, $description] = self::getTitleAndDescription($followup);

        if (empty($title) || empty($description)) {
            return $timeline;
        }

        if ($followup->task->owner) {
            $badges[] = $timeline->addAvatarBadge($followup->task->owner->avatar_url, $followup->task->owner->full_name);
        }
        $badges[] = $timeline->addBadge($followup->task->workflow->type->toPersian(), ColorEnum::Gray);
        $badges[] = $timeline->addBadge($followup->task->current_state_position->toPersian(), ColorEnum::Brown);

        $timeline->addItem(
            $followup->created_at,
            $followup->type->toClass(),
            $title,
            ColorEnum::Primary,
            $description,
            $followup?->task?->user?->full_name ?? $followup?->task?->full_name ?? 'کاربر',
            $followup?->task?->user?->avatar_url,
            ...$badges
        );

        return $timeline;
    }

    public static function getTitleAndDescription($followup): array
    {
        $title = '';
        $description = '';
        if ($followup->type->isRefer()) {
            $title = 'پیگیری جدید';
            $callCenter1 = $followup->task->creator->full_name ?? 'کالسنتر';
            $callCenter2 = $followup->referTo->full_name ?? 'کالسنتر';
            $description = sprintf("%s تسک را به %s با این توضیحات ارجاع داد: %s", $callCenter1, $callCenter2, $followup->result);
        }

        if ($followup->type->isFollowup() && $followup->channel !== null) {
            $title = 'پیگیری جدید';
            $description = $followup->result;
        }

        if ($followup->type->isCoupon()) {
            $title = 'صدور کد تخفیف';
            $text = [];
            foreach ($followup->task->coupons as $coupon) {
                $value = $coupon->type->isPercent() ? "$coupon->value%" : nice_price($coupon->value);
                $callCenter = $coupon->creator?->full_name ?? 'کالسنتر';
                $text[] = sprintf("کد تخفیف %s با لیبل %s توسط %s صادر شد.", $value, $coupon->label, $callCenter);

                $description = implode('\n', $text);
            }
        }

        if ($followup->type->isNotice()) {
            $title = 'ارسال پیام به کاربر';
            $channel = $followup->channel->toPersian();
            $user = $followup->task?->user?->full_name ?? $followup->task->full_name ?? 'کاربر';
            $callCenter = $followup->creator?->full_name ?? 'کالسنتر';
            $description = sprintf("ارسال پیام در %s به %s توسط %s: %s", $channel, $user, $callCenter, $followup->payload->get('content'));
        }

        if ($followup->type->isTaskChanges()) {
            $title = 'ویرایش تسک';
            $callCenter = $followup->creator->full_name ?? 'کالسنتر';
            $description = sprintf("تغییر در تسک توسط %s: %s", $callCenter, $followup->result);
        }

        return [$title, $description];
    }
}
