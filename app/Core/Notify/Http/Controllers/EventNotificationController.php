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
use App\Core\General\Services\BusinessEvent\ActionConditions;
use App\Core\General\Services\BusinessEvent\EventUtility;
use App\Core\General\Services\BusinessEvent\EventVariableUtility;
use App\Core\General\Services\BusinessEvent\TargetUsers;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Notify\Entities\EventNotification;
use App\Core\Notify\Enums\EmailTheme;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Http\Filters\EventNotificationFilter;
use App\Core\Notify\Http\Requests\BulkEventNotificationRequest;
use App\Core\Notify\Http\Requests\CreateEventNotificationRequest;
use App\Core\Notify\Http\Requests\UpdateEventNotificationRequest;
use App\Core\Notify\Http\Transformers\EventNotificationTransformer;
use App\Core\Notify\Http\Transformers\EventTransformer;
use App\Core\Notify\Mappers\EventNotificationMapper;
use App\Core\Notify\Mappers\NotificationContentMapper;
use App\Core\Notify\Services\EventNotification\CreateEventNotification;
use App\Core\Notify\Services\EventNotification\EventNotificationService;
use App\Core\Notify\Services\EventNotification\UpdateEventNotification;
use App\Core\Platform\Event\Entities\Event;
use App\Transformers\EnumTransformer;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class EventNotificationController extends Controller
{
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
        $events = EventUtility::getEvents(BusinessEvent::class);

        return WebResponse::view(
            'modules.core.notify.event-notification.form',
            compact('events')
        );
    }

    public function edit(EventNotification $eventNotification, Request $request)
    {
        $events = EventUtility::getEvents(BusinessEvent::class);
        $event  = $eventNotification->event;
        if (!EventUtility::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }
        $targetUsers          =  TargetUsers::getEventTargetUsers($event);
        $conditions           = ActionConditions::getEventConditions($event);
        $customVariableKeys   = EventVariableUtility::getVariableKeys($event);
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
                'targetUsers',
                'conditions',
                'customVariableKeys',
                'notificationChannels',
                'mailThemes',
            )
        );
    }

    public function create(
        CreateEventNotificationRequest $request,
        EventNotificationService $eventNotifyService,
        CreateEventNotification $createService,
    ) {
        /** @var Event $event */
        $event = Event::query()->find($request->get('event'));
        if (!EventUtility::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $content      = NotificationContentMapper::requestMap($request);
        $notification = $eventNotifyService->storeNotification($content);

        $data = EventNotificationMapper::requestMap(
            request: $request,
            creator: Auth::user(),
            notification: $notification,
            event: $event
        );
        $createService->execute($data);

        return JsonResponse::success('نوتیفیکیشن با موفقیت ذخیره شد.');
    }

    public function update(
        EventNotification $eventNotification,
        UpdateEventNotificationRequest $request,
        EventNotificationService $eventNotifyService,
        UpdateEventNotification $updateService,
    ) {
        /** @var Event $event */
        $event = Event::query()->find($request->get('event'));
        if (!EventUtility::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $content = NotificationContentMapper::requestMap($request);
        $content->setNotificationId($eventNotification->notification->id);
        $notification = $eventNotifyService->storeNotification($content);

        $data = EventNotificationMapper::requestMap(
            request: $request,
            creator: Auth::user(),
            notification: $notification,
            event: $event
        );
        $updateService->execute($eventNotification, $data);

        return JsonResponse::success('نوتیفیکیشن با موفقیت ذخیره شد.');
    }

    public function delete(EventNotification $eventNotification)
    {
        $eventNotification->delete();

        return JsonResponse::success('نوتیفیکیشن مورد نظر با موفقیت حذف شد.');
    }

    public function updateForm(Request $request, EventTransformer $eventTransformer)
    {
        try {
            $event               = Event::query()->find((int) $request->get('event'));
            $eventData           = $eventTransformer->transform($event);
            $eventData['events'] = EventUtility::getEvents(BusinessEvent::class);
            $html                = WebResponse::viewRender(
                'modules.core.notify.event-notification.partials._notification-form',
                $eventData
            );
        } catch (\InvalidArgumentException $e) {
            return JsonResponse::forbidden($e->getMessage());
        }

        return JsonResponse::success('', compact('html'));
    }

    public function bulkStore(
        BulkEventNotificationRequest $request,
        EventNotificationService $eventNotifyService,
        UpdateEventNotification $updateService,
        CreateEventNotification $createService,
    ) {
        $allData = $request->get('notifications');
        foreach ($allData as $eventNotifyName => $data) {
            /** @var Event $event */
            $event = Event::query()->find($data['event']);
            if (!EventUtility::eventIsValid($event)) {
                continue;
            }

            $eventNotification = EventNotification::query()
                ->where('name', $eventNotifyName)
                ->first()
            ;

            $content = NotificationContentMapper::requestMap($data);
            $content->setNotificationId($eventNotification?->notification->id);
            $notification = $eventNotifyService->storeNotification($content);

            $eventNotificationData = EventNotificationMapper::requestMap(
                request: $data,
                creator: Auth::user(),
                notification: $notification,
                event: $event,
                name: $eventNotifyName
            );

            if (!$eventNotification) {
                $createService->execute($eventNotificationData);

                continue;
            }

            $updateService->execute($eventNotification, $eventNotificationData);
        }

        return JsonResponse::success('اطلاعیه ها با موفقیت ذخیره شدند.');
    }
}
