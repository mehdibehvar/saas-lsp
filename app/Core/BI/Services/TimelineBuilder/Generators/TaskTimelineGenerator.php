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

        $faker = fake('fa_IR');
        $timeline->addItem(
            now(),
            'si-user',
            $faker->sentence(5),
            $faker->sentence(10),
            ColorEnum::Success,
            $faker->name(),
            Vite::asset('resources/assets/img/demo/avatar/'.rand(1,22).'.png'),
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

        $position = $task->state->position;
        $state = $task->current_state_position;

        $userFullName = $task?->user?->full_name ?? $task->full_name;
        $timeline->addItem(
            $task->created_at,
            'si-note',
            'ایجاد تسک',
            "یک تسک جدید برای پیگیری دوره {$task->entity->title} برای کاربر {$userFullName} ایجاد کرد",
            ColorEnum::Success,
            $task?->owner?->full_name,
            $task?->owner?->avatar_url,
            $timeline->addBadge($position->toUserSidePersian(), ColorEnum::convert($position->colorClass())),
            $timeline->addBadge($state->toUserSidePersian(), ColorEnum::convert($state->colorClass())),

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

        $position = $task->state->position;
        $state = $task->current_state_position;

        $userFullName = $task?->user?->full_name ?? $task->full_name;
        $timeline->addItem(
            $task->created_at,
            'si-note',
            'ایجاد تسک',
            "یک تسک جدید برای پیگیری دوره {$task->entity->title} برای کاربر {$userFullName} ایجاد کرد",
            ColorEnum::Success,
            $task?->owner?->full_name,
            $task?->owner?->avatar_url,
            $timeline->addBadge($position->toUserSidePersian(), ColorEnum::convert($position->colorClass())),
            $timeline->addBadge($state->toUserSidePersian(), ColorEnum::convert($state->colorClass())),
        );

        return $timeline;
    }
}