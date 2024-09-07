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

        $badges = [];
        if ($position = $followup->currentState->position) {
            $badges[] = $timeline->addBadge($position->toUserSidePersian(), ColorEnum::convert($position->colorClass()));

        }
        if ($successProbability = $followup->success_probability) {
            $badges[] = $timeline->addBadge($successProbability->toPersian(), ColorEnum::convert($successProbability->toClass()));
        }

        $timeline->addItem(
            $followup->created_at,
            $followup->type->toClass(),
            $followup->type->toPersian(),
            $followup->result,
            ColorEnum::Primary,
            $followup?->creator?->full_name,
            $followup?->creator?->avatar_url,
            ...$badges
        );

        return $timeline;
    }
}