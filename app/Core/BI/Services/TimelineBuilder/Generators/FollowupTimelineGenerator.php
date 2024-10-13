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
        if ($followup->task->workflow->type !== WorkflowType::Sale) {
            return $timeline;
        }
        $timeline->setChannelName(CrmTimelineWidget::ChannelName);
        $timeline->setEventName(CrmTimelineWidget::EventName);

        $timeline->addItem(
            dateTime: $followup->created_at,
            icon: $followup->type->toClass(),
            title: $followup->type->toPersian(),
            color: ColorEnum::Primary,
            description: $followup->result,
            badgeName: $followup?->creator?->full_name,
            badgeImage: $followup?->creator?->avatar_url,
        );

        return $timeline;
    }
}
