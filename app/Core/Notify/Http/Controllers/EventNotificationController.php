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

namespace App\Core\Notify\Http\Controllers;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationData;
use App\Core\Notify\Entities\EventNotification;
use App\Core\Notify\Enums\EmailTheme;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Http\Filters\EventNotificationFilter;
use App\Core\Notify\Http\Transformers\EventNotificationTransformer;
use App\Core\Notify\Http\Transformers\EventTransformer;
use App\Core\Notify\Services\EventNotification\EventNotificationProcessor;
use App\Core\Notify\Services\Notification\NotificationCreator;
use App\Core\Notify\Validators\NotificationMessageValidator;
use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Transformers\EnumTransformer;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class EventNotificationController extends Controller
{
    private EventTransformer $eventTransformer;

    private EventNotificationProcessor $eventProcessor;

    public function __construct(
        EventTransformer $eventTransformer,
        EventNotificationProcessor $eventProcessor
    ) {
        $this->eventTransformer = $eventTransformer;
        $this->eventProcessor   = $eventProcessor;
    }

    public function list(Request $request)
    {
        $eventNotifications = (new EventNotificationFilter())
            ->with(['event', 'notification', 'notification.items'])
            ->where('entity_type', '=', null)
            ->search($request->get('s'))
            ->latest()
            ->paginate((int) $request->get('p', config('pagination.default_per_page')))
        ;
        $eventNotifications = EventNotificationTransformer::collection($request, $eventNotifications);

        return WebResponse::view(
            'modules.core.notify.event-notification.list',
            compact('eventNotifications')
        );
    }

    public function add()
    {
        $events = BusinessEventUtil::getEvents(BusinessEvent::class);

        return WebResponse::view(
            'modules.core.notify.event-notification.form',
            compact('events')
        );
    }

    public function edit(EventNotification $eventNotification, Request $request)
    {
        $events = BusinessEventUtil::getEvents(BusinessEvent::class);
        $event  = $eventNotification->event;
        if (!BusinessEventUtil::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }
        $columns              = $event->payload['columns'] ?? [];
        $conditions           = BusinessEventUtil::getConditions($event);
        $customVariableKeys   = BusinessEventUtil::getCustomVariableKeys($event);
        $notificationChannels = (new EnumTransformer($request))
            ->transformMany(NotificationChannel::activeChannels())
            ->toArray()
        ;
        $mailThemes = (new EnumTransformer($request))
            ->transformMany(EmailTheme::cases())
            ->toArray()
        ;

        return WebResponse::view(
            'modules.core.notify.event-notification.form',
            compact(
                'events',
                'eventNotification',
                'event',
                'columns',
                'conditions',
                'customVariableKeys',
                'notificationChannels',
                'mailThemes',
            )
        );
    }

    public function createOrUpdate(EventNotification $eventNotification, Request $request)
    {
        $validator = NotificationMessageValidator::validateOrFail($request->all());

        /** @var Event $event */
        $event = Event::query()->find($validator->get('event'));
        if (!BusinessEventUtil::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $content = (new NotificationContent($validator->get('channels'), $validator->get('title')))
            ->setSubject($validator->get('payload')['mail_title'] ?? null)
            ->setMailTheme($validator->get('payload')['mail_theme'] ?? null)
            ->setMailContent($validator->get('content_mail'))
            ->setSmsContent($validator->get('content_sms'))
            ->setAppContent($validator->get('content_app'))
            ->setTelegramContent($validator->get('content_telegram'))
        ;
        $notificationData = new NotificationData($content, [], NotificationType::EventBase);
        if ($eventNotification->exists) {
            $notification = $eventNotification->notification;
        }
        $notification = resolve(NotificationCreator::class)
            ->handle($notificationData, $notification ?? null)
        ;

        $eventNotification->creator_id      = Auth::id();
        $eventNotification->event_id        = $event->id;
        $eventNotification->notification_id = $notification->id;
        $eventNotification->entity_type     = $validator->get('entity_type');
        $eventNotification->entity_id       = $validator->get('entity_id');
        $eventNotification->user_id_column  = $validator->get('user_id_column');
        $eventNotification->is_active       = !empty($validator->get('is_active'));
        $eventNotification->condition       = BusinessEventUtil::getConditionProperties($event, $request->all());
        $eventNotification->payload         = $validator->get('payload');
        $eventNotification->save();

        return JsonResponse::success('نوتیفیکیشن با موفقیت ذخیره شد.');
    }

    public function delete(EventNotification $eventNotification)
    {
        $eventNotification->delete();

        return JsonResponse::success('نوتیفیکیشن مورد نظر با موفقیت حذف شد.');
    }

    public function updateForm(Request $request)
    {
        try {
            $event               = Event::query()->find((int) $request->get('event'));
            $eventData           = $this->eventTransformer->transform($event);
            $eventData['events'] = BusinessEventUtil::getEvents(BusinessEvent::class);
            $html                = WebResponse::viewRender(
                'modules.core.notify.event-notification.partials._notification-form',
                $eventData
            );

            return JsonResponse::success('', compact('html'));
        } catch (\InvalidArgumentException $e) {
            return JsonResponse::forbidden($e->getMessage());
        }
    }

    public function handleNotificationProcessing(Request $request)
    {
        $data = $request->all();
        $notifications = $data['notifications'] ?? [];

        $this->eventProcessor->processNotifications($notifications);

        return JsonResponse::success('نوتیفیکیشن با موفقیت ذخیره شد.');
    }
}
