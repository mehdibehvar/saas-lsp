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
use App\Core\Notify\Entities\NotificationMessage;
use App\Core\Notify\Enums\EmailTheme;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Http\Filters\NotificationMessageFilter;
use App\Core\Notify\Validators\NotificationMessageValidator;
use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Transformers\EnumTransformer;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class NotificationMessageController extends Controller
{
    public function list(Request $request)
    {
        $notificationMessages = (new NotificationMessageFilter())
            ->search($request->get('s'))
            ->latest()
            ->paginate((int) $request->get('p', config('pagination.default_per_page')))
        ;

        return WebResponse::view(
            'modules.core.notification.list',
            compact('notificationMessages')
        );
    }

    public function add(Request $request)
    {
        $events               = BusinessEventUtil::getEvents(BusinessEvent::class);
        $notificationChannels = (new EnumTransformer($request))
            ->transformMany(NotificationChannel::activeChannels())
            ->toArray()
        ;
        $mailThemes = (new EnumTransformer($request))
            ->transformMany(EmailTheme::cases())
            ->toArray()
        ;

        return WebResponse::view(
            'modules.core.notification.form',
            compact('events', 'notificationChannels', 'mailThemes')
        );
    }

    public function edit(NotificationMessage $notificationMessage, Request $request)
    {
        $events = BusinessEventUtil::getEvents(BusinessEvent::class);
        $event  = $notificationMessage->event;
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
            'modules.core.notification.form',
            compact(
                'events',
                'notificationMessage',
                'event',
                'columns',
                'conditions',
                'customVariableKeys',
                'notificationChannels',
                'mailThemes',
            )
        );
    }

    public function createOrUpdate(NotificationMessage $notificationMessage, Request $request)
    {
        $validator = NotificationMessageValidator::validateOrFail($request->all());
        $data      = $validator->only([
            'event', 'user_id_column', 'title',
            'channels', 'content_sms', 'content_mail',
            'content_app', 'content_telegram', 'is_active',
            'payload', 'entity_type', 'entity_id',
        ]);

        $event = Event::query()->find($data['event']);
        if (!BusinessEventUtil::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $notificationMessage->event_id         = $data['event'];
        $notificationMessage->entity_type      = $data['entity_type'] ?? null;
        $notificationMessage->entity_id        = $data['entity_id']   ?? null;
        $notificationMessage->title            = $data['title'];
        $notificationMessage->user_id_column   = $data['user_id_column'];
        $notificationMessage->channels         = $data['channels'];
        $notificationMessage->content_sms      = $data['content_sms'];
        $notificationMessage->content_mail     = $data['content_mail'];
        $notificationMessage->content_app      = $data['content_app'];
        $notificationMessage->content_telegram = $data['content_telegram'];
        $notificationMessage->is_active        = isset($data['is_active']);
        $notificationMessage->condition        = BusinessEventUtil::getConditionProperties($event, $request->all());
        $notificationMessage->payload          = $data['payload'] ?? null;
        $notificationMessage->save();

        return JsonResponse::success('نوتیفیکیشن با موفقیت ذخیره شد.');
    }

    public function delete(NotificationMessage $notificationMessage)
    {
        $notificationMessage->delete();

        return JsonResponse::success('نوتیفیکیشن مورد نظر با موفقیت حذف شد.');
    }

    // TODO: refactor method updateForm.
    public function updateForm(Request $request)
    {
        $events = BusinessEventUtil::getEvents(BusinessEvent::class);
        $event  = Event::query()->find($request->get('event'));
        if (!BusinessEventUtil::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $notificationChannels = (new EnumTransformer($request))
            ->transformMany(NotificationChannel::activeChannels())
            ->toArray()
        ;
        $mailThemes = (new EnumTransformer($request))
            ->transformMany(EmailTheme::cases())
            ->toArray()
        ;
        $conditions         = BusinessEventUtil::getConditions($event);
        $customVariableKeys = BusinessEventUtil::getCustomVariableKeys($event);
        $columns            = $event->payload['columns'] ?? [];
        $html               = WebResponse::viewRender(
            'modules.core.notification.partials._notification-form',
            compact(
                'event',
                'events',
                'columns',
                'conditions',
                'customVariableKeys',
                'notificationChannels',
                'mailThemes',
            )
        );

        return JsonResponse::success('', [
            'html' => $html,
        ]);
    }
}
