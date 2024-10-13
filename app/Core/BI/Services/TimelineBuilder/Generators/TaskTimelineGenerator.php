<?php

namespace App\Core\BI\Services\TimelineBuilder\Generators;

use App\Core\BI\Events\TimelineEvent;
use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Types\Timeline;
use App\Core\BI\Services\Widgets\CrmTimelineWidget;
use App\Core\BPMS\Enums\WorkflowType;
use Illuminate\Support\Facades\Vite;

class TaskTimelineGenerator
{
    public static function sample(): void
    {
        $timeline = (new Timeline());
        $timeline->setChannelName(CrmTimelineWidget::ChannelName);
        $timeline->setEventName(CrmTimelineWidget::EventName);

        $timeline->addItem(
            dateTime: now(),
            icon: 'si-user',
            title: FAKER('question'),
            color: ColorEnum::Success,
            description: FAKER('article'),
            badgeName: FAKER('full_name'),
            badgeImage: Vite::asset('resources/assets/img/demo/avatar/' . rand(1, 22) . '.png'),
        );

        event(new TimelineEvent($timeline));
    }

    public static function create(Timeline $timeline, $task): Timeline
    {
        if ($task->workflow->type !== WorkflowType::Sale) {
            return $timeline;
        }
        $timeline->setChannelName(CrmTimelineWidget::ChannelName);
        $timeline->setEventName(CrmTimelineWidget::EventName);

        $userFullName = $task?->user?->full_name ?? $task->full_name;
        $timeline->addItem(
            dateTime: $task->created_at,
            icon: 'si-note',
            title: 'ایجاد تسک',
            color: ColorEnum::Success,
            description: "یک تسک جدید برای پیگیری دوره {$task->entity->title} برای کاربر {$userFullName} ایجاد کرد",
            badgeName: $task?->owner?->full_name,
            badgeImage: $task?->owner?->avatar_url,
        );

        return $timeline;
    }

    public function update(Timeline $timeline, $task): Timeline
    {
        if ($task->workflow->type !== WorkflowType::Sale) {
            return $timeline;
        }
        $timeline->setChannelName(CrmTimelineWidget::ChannelName);
        $timeline->setEventName(CrmTimelineWidget::EventName);

        $userFullName = $task?->user?->full_name ?? $task->full_name;
        $timeline->addItem(
            dateTime: $task->created_at,
            icon: 'si-note',
            title: 'ایجاد تسک',
            color: ColorEnum::Success,
            description: "یک تسک جدید برای پیگیری دوره {$task->entity->title} برای کاربر {$userFullName} ایجاد کرد",
            badgeName: $task?->owner?->full_name,
            badgeImage: $task?->owner?->avatar_url,
        );

        return $timeline;
    }
}
