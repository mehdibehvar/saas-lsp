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
use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Notify\Enums\EmailTheme;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Http\Filters\EventNotifyConfigFilter;
use App\Core\Notify\Http\Requests\BulkEventNotifyConfigRequest;
use App\Core\Notify\Http\Requests\CreateEventNotifyConfigRequest;
use App\Core\Notify\Http\Requests\UpdateEventNotifyConfigRequest;
use App\Core\Notify\Http\Transformers\EventNotifyConfigTransformer;
use App\Core\Notify\Http\Transformers\EventTransformer;
use App\Core\Notify\Mappers\EventNotifyConfigMapper;
use App\Core\Notify\Mappers\NotifyContentMapper;
use App\Core\Notify\Services\EventNotifyConfig\EventNotifyConfigService;
use App\Core\Platform\Event\Entities\Event;
use App\Transformers\EnumTransformer;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class EventNotifyConfigController extends Controller
{
    public function list(Request $request)
    {
        $eventNotifyConfigs = (new EventNotifyConfigFilter())
            ->with(['event', 'notification', 'notification.items'])
            ->where('entity_type', '=', null)
            ->search($request->get('s'))
            ->latest()
            ->paginate((int) $request->get('p', config('pagination.default_per_page')))
        ;
        $eventNotifyConfigs = EventNotifyConfigTransformer::collection($request, $eventNotifyConfigs);

        return WebResponse::view(
            'modules.core.notify.event-notification.list',
            compact('eventNotifyConfigs')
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

    public function edit(EventNotifyConfig $eventNotifyConfig, Request $request)
    {
        $events = EventUtility::getEvents(BusinessEvent::class);
        $event  = $eventNotifyConfig->event;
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
                'eventNotifyConfig',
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
        CreateEventNotifyConfigRequest $request,
        EventNotifyConfigService       $eventNotifyConfigService,
    ) {
        /** @var Event $event */
        $event = Event::query()->find($request->get('event'));
        if (!EventUtility::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        try {
            $content = NotifyContentMapper::fromRequest($request);
            $eventNotifyConfigData = EventNotifyConfigMapper::requestMap(
                request: $request,
                creator: Auth::user(),
                event: $event
            );
            $eventNotifyConfigService->create($eventNotifyConfigData, $content);
        } catch (\Throwable $exception) {
            Log::error($exception->getMessage(), compact('exception'));

            return JsonResponse::forbidden('مشکلی رخ داده است.');
        }

        return JsonResponse::success('نوتیفیکیشن با موفقیت ذخیره شد.');
    }

    public function update(
        EventNotifyConfig              $eventNotifyConfig,
        UpdateEventNotifyConfigRequest $request,
        EventNotifyConfigService       $eventNotifyConfigService,
    ) {
        /** @var Event $event */
        $event = Event::query()->find($request->get('event'));
        if (!EventUtility::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        try {
            $content = NotifyContentMapper::fromRequest($request);
            $eventNotifyConfigData = EventNotifyConfigMapper::requestMap(
                request: $request,
                creator: Auth::user(),
                event: $event
            );
            $eventNotifyConfigService->update(
                $eventNotifyConfig,
                $eventNotifyConfigData,
                $content
            );
        } catch (\Throwable $exception) {
            Log::error($exception->getMessage(), compact('exception'));

            return JsonResponse::forbidden('مشکلی رخ داده است.');
        }

        return JsonResponse::success('نوتیفیکیشن با موفقیت ذخیره شد.');
    }

    public function delete(EventNotifyConfig $eventNotifyConfig)
    {
        $eventNotifyConfig->delete();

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
        BulkEventNotifyConfigRequest $request,
        EventNotifyConfigService       $eventNotifyConfigService,
    ) {
        $allData = $request->get('notifications');
        foreach ($allData as $eventNotifyName => $data) {
            /** @var Event $event */
            $event = Event::query()->find($data['event']);
            if (!EventUtility::eventIsValid($event)) {
                continue;
            }

            $eventNotifyConfig = EventNotifyConfig::query()
                ->where('name', $eventNotifyName)
                ->first()
            ;

            $content = NotifyContentMapper::fromRequest($data);
            $eventNotifyConfigData = EventNotifyConfigMapper::requestMap(
                request: $data,
                creator: Auth::user(),
                event: $event,
                name: $eventNotifyName
            );

            if (!$eventNotifyConfig) {
                $eventNotifyConfigService->create($eventNotifyConfigData, $content);

                continue;
            }

            $eventNotifyConfigService->update(
                $eventNotifyConfig,
                $eventNotifyConfigData,
                $content
            );
        }

        return JsonResponse::success('اطلاعیه ها با موفقیت ذخیره شدند.');
    }
}
