<?php

namespace App\Core\Notification\Http\Controllers;

use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Notification\Entities\NotificationMessage;
use App\Core\Notification\Http\Filters\NotificationMessageFilter;
use App\Core\Notification\Validators\NotificationMessageValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class NotificationMessageController extends Controller
{
    public function list(Request $request)
    {
        $pageSize = $request->get('p') ?? config('pagination.default_per_page');
        $notificationMessages = (new NotificationMessageFilter)
            ->search($request->get('s'))
            ->paginate($pageSize);

        return WebResponse::appView(
            'modules.core.notification.list',
            compact('notificationMessages')
        );
    }

    public function add()
    {
        $events = BusinessEventUtil::getEvents(BusinessEvent::class);

        return WebResponse::appView('modules.core.notification.form', compact('events'));
    }

    public function edit(NotificationMessage $notificationMessage)
    {
        $events = BusinessEventUtil::getEvents(BusinessEvent::class);
        $event = $notificationMessage->event;
        if (! BusinessEventUtil::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }
        $columns = $event->payload['columns'] ?? [];
        $conditions = BusinessEventUtil::getConditions($event);
        $customVariableKeys = BusinessEventUtil::getCustomVariableKeys($event);

        return WebResponse::appView(
            'modules.core.notification.form',
            compact('events', 'notificationMessage', 'event', 'columns', 'conditions', 'customVariableKeys')
        );
    }

    public function createOrUpdate(NotificationMessage $notificationMessage, Request $request)
    {
        $validator = NotificationMessageValidator::validateOrFail($request->all());
        $data = $validator->only([
                                     'event', 'user_id_column', 'title',
                                     'channels', 'content_sms', 'content_mail',
                                     'content_app', 'content_telegram', 'is_active',
                                     'payload',
                                 ]);

        $event = Event::query()->find($data['event']);
        if (! BusinessEventUtil::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $notificationMessage->event_id = $data['event'];
        $notificationMessage->title = $data['title'];
        $notificationMessage->user_id_column = $data['user_id_column'];
        $notificationMessage->channels = $data['channels'];
        $notificationMessage->content_sms = $data['content_sms'];
        $notificationMessage->content_mail = $data['content_mail'];
        $notificationMessage->content_app = $data['content_app'];
        $notificationMessage->content_telegram = $data['content_telegram'];
        $notificationMessage->is_active = isset($data['is_active']);
        $notificationMessage->condition = BusinessEventUtil::getConditionProperties($event, $request->all());
        $notificationMessage->payload = $data['payload'] ?? null;
        $notificationMessage->save();

        return JsonResponse::success('اطلاعیه با موفقیت ذخیره شد.');
    }

    public function delete(NotificationMessage $notificationMessage)
    {
        $notificationMessage->delete();

        return JsonResponse::success('اطلاعیه مورد نظر با موفقیت حذف شد.');
    }

    public function updateForm(Request $request)
    {
        $events = BusinessEventUtil::getEvents(BusinessEvent::class);

        $event = Event::query()->find($request->get('event'));
        if (! BusinessEventUtil::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $conditions = BusinessEventUtil::getConditions($event);
        $customVariableKeys = BusinessEventUtil::getCustomVariableKeys($event);
        $columns = $event->payload['columns'] ?? [];
        $html = WebResponse::appViewRender(
            'modules.core.notification.partials._notification-form',
            compact('event', 'events', 'columns', 'conditions', 'customVariableKeys')
        );

        return JsonResponse::success('', ['html' => $html]);
    }
}
