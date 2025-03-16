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
            now(),
            'si-user',
            FAKER('question'),
            ColorEnum::Success,
            FAKER('article'),
            FAKER('full_name'),
            Vite::asset('resources/assets/img/demo/avatar/'.rand(1, 22).'.png'),
            $timeline->addAvatarBadge(Vite::asset('resources/assets/img/demo/avatar/'.rand(1, 22).'.png'), FAKER('full_name')),
            $timeline->addBadge('فروش', ColorEnum::Gray),
            $timeline->addBadge('سرنخ', ColorEnum::Brown),
        );

        event(new TimelineEvent($timeline));
    }

    public static function create(Timeline $timeline, $task): Timeline
    {
        if ($task->workflow->type !== WorkflowType::SALES) {
            return $timeline;
        }
        $timeline->setChannelName(CrmTimelineWidget::ChannelName);
        $timeline->setEventName(CrmTimelineWidget::EventName);

        [$title, $description] = self::getTitleAndDescription($task);

        if (empty($title) || empty($description)) {
            return $timeline;
        }

        if ($task->owner) {
            $badges[] = $timeline->addAvatarBadge($task->owner->avatar_url, $task->owner->full_name);
        }
        $badges[] = $timeline->addBadge($task->workflow->type->toPersian(), ColorEnum::Gray);
        $badges[] = $timeline->addBadge($task->current_state_position->toPersian(), ColorEnum::Brown);

        $timeline->addItem(
            $task->created_at,
            'si-note',
            $title,
            ColorEnum::Success,
            $description,
            $task?->user?->full_name ?? $task->full_name ?? 'کاربر',
            $task?->user?->avatar_url,
            ...$badges
        );

        return $timeline;
    }

    public static function retry(Timeline $timeline, $task, $taskData): Timeline
    {
        if ($task->workflow->type !== WorkflowType::SALES) {
            return $timeline;
        }
        $timeline->setChannelName(CrmTimelineWidget::ChannelName);
        $timeline->setEventName(CrmTimelineWidget::EventName);

        $title = 'درخواست مجدد کاربر';
        $source = $taskData->sourceTitle;
        $user = $task->user?->full_name ?? $task->full_name;
        $description = sprintf("از طریق %s درخواست پیگیری مجدد این تسک برای %s ثبت شد.", $source, $user);

        if ($task->owner) {
            $badges[] = $timeline->addAvatarBadge($task->owner->avatar_url, $task->owner->full_name);
        }
        $badges[] = $timeline->addBadge($task->workflow->type->toPersian(), ColorEnum::Gray);
        $badges[] = $timeline->addBadge($task->current_state_position->toPersian(), ColorEnum::Brown);


        $timeline->addItem(
            $task->created_at,
            'si-note',
            $title,
            ColorEnum::Success,
            $description,
            $task?->user?->full_name ?? $task->full_name ?? 'کاربر',
            $task?->user?->avatar_url,
            ...$badges
        );

        return $timeline;
    }

    public static function import(Timeline $timeline, $count, $callCenterName, $date): Timeline
    {
        $timeline->setChannelName(CrmTimelineWidget::ChannelName);
        $timeline->setEventName(CrmTimelineWidget::EventName);

        $title = 'تسک جدید از اکسل';
        $description = sprintf("%s تسک جدیدی توسط %s از طریق بارگذاری فایل اکسل ایجاد شد.", $count, $callCenterName);

        $timeline->addItem(
            $date,
            'si-note',
            $title,
            ColorEnum::Success,
            $description
        );

        return $timeline;
    }

    public static function getTitleAndDescription($task): array
    {
        $title = '';
        $description = '';
        $source = $task->source;
        if(null === $source) {
            return [$title, $description];
        }

        if ($source->title === 'فرم فرایند در سایت') {
            $title = 'تسک جدید از سایت';
            $user = $task->user?->full_name ?? 'کاربر';
            $description = sprintf("با تکمیل فرم از طریق سایت یک تسک جدید توسط %s ایجاد شد.", $user);
        }

        if ($source->title === 'لندینگ دوره') {
            $title = 'تسک جدید از سایت';
            $user = $task->user?->full_name ?? 'کاربر';
            $entity = $task->entity->title_short;
            $description = sprintf("%s از طریق سایت درخواست خود را برای دوره %s ارسال کرد.", $user, $entity);
        }

        if ($source->title === 'کد پیامکی') {
            $title = 'تسک جدید از کد پیامکی';
            $smsConfig = $task->sourceEntities->where('entity_type', 'notify_sms_code_configs')->first();
            $code = $smsConfig->entity->code ?? '';
            $user = $task->user?->full_name ?? 'کاربر';
            $description = sprintf("با ارسال کد پیامکی %s تسک جدیدی برای %s ساخته شد.", $code,$user);
        }

        if ($source->title === 'ثبت دستی') {
            $title = 'تسک جدید دستی';
            $callCenter = $task->creator?->full_name ?? 'کالسنتر';
            $description = sprintf("%s به صورت دستی تسک جدیدی ایجاد کرد.", $callCenter);
        }

        return [$title, $description];
    }
}
