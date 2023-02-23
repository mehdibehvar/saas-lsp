<?php

namespace App\Core\Notification\Http\Controllers;

use App\Core\Event\Entities\Event;
use App\Core\Event\Utilities\EventUtil;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Notification\Entities\NotificationTemplate;
use App\Core\Notification\Http\Filters\NotificationTemplateFilter;
use App\Core\Notification\Utilities\NotificationEventUtil;
use App\Core\Notification\Validators\NotificationTemplateValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class NotificationTemplateController extends Controller
{
    public function list(Request $request)
    {
        $pageSize = $request->get('p') ?? config('pagination.default_per_page');
        $notificationTemplates = (new NotificationTemplateFilter)
            ->search($request->get('s'))
            ->paginate($pageSize);

        return WebResponse::appView(
            'module.core.notification.list',
            compact('notificationTemplates')
        );
    }

    public function add()
    {
        $events = EventUtil::getEvents(BusinessEvent::class);

        return WebResponse::appView('module.core.notification.form', compact('events'));
    }

    public function edit(NotificationTemplate $notificationTemplate)
    {
        $events = EventUtil::getEvents(BusinessEvent::class);
        $event = $notificationTemplate->event;
        if (! EventUtil::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }
        $columns = $event->payload['columns'] ?? [];
        $conditions = NotificationEventUtil::getRequiredConditions($event);

        return WebResponse::appView(
            'module.core.notification.form',
            compact('events', 'notificationTemplate', 'event', 'columns', 'conditions')
        );
    }

    public function createOrUpdate(NotificationTemplate $notificationTemplate, Request $request)
    {
        $validator = NotificationTemplateValidator::validateOrFail($request->all());
        $data = $validator->only([
                                     'event', 'user_id_column', 'title',
                                     'channels', 'content_sms', 'content_email',
                                     'content_app', 'content_telegram', 'is_active',
                                 ]);

        $event = Event::query()->find($data['event']);
        if (! EventUtil::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $notificationTemplate->event_id = $data['event'];
        $notificationTemplate->title = $data['title'];
        $notificationTemplate->user_id_column = $data['user_id_column'];
        $notificationTemplate->channels = $data['channels'];
        $notificationTemplate->content_sms = $data['content_sms'];
        $notificationTemplate->content_email = $data['content_email'];
        $notificationTemplate->content_app = $data['content_app'];
        $notificationTemplate->content_telegram = $data['content_telegram'];
        $notificationTemplate->is_active = isset($data['is_active']);
        $notificationTemplate->condition = NotificationEventUtil::getConditionProperties($event, $request);
        $notificationTemplate->save();

        return JsonResponse::success('اطلاعیه با موفقیت ذخیره شد.');
    }

    public function delete(NotificationTemplate $notificationTemplate)
    {
        $notificationTemplate->delete();

        return JsonResponse::success('اطلاعیه مورد نظر با موفقیت حذف شد.');
    }

    public function updateForm(Request $request)
    {
        $events = EventUtil::getEvents(BusinessEvent::class);

        $event = Event::query()->find($request->get('event'));
        if (! EventUtil::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $conditions = NotificationEventUtil::getRequiredConditions($event);
        $columns = $event->payload['columns'] ?? [];
        $html = WebResponse::appViewRender(
            'module.core.notification.partials._notification-form',
            compact('event', 'events', 'columns', 'conditions')
        );

        return JsonResponse::success('', ['html' => $html]);
    }
}
