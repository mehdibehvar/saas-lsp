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
            $followup->created_at,
            $followup->type->toClass(),
            $followup->type->toPersian(),
            $followup->result,
            ColorEnum::Primary,
            $followup?->creator?->full_name,
            $followup?->creator?->avatar_url,
        );

        return $timeline;
    }
}