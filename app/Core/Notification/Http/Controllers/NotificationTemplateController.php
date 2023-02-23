<?php

namespace App\Core\Notification\Http\Controllers;

use App\Core\Event\Utilities\EventUtil;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Notification\Entities\NotificationTemplate;
use App\Core\Notification\Http\Filters\NotificationTemplateFilter;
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

        return WebResponse::appView(
            'module.core.notification.form',
            compact('events', 'notificationTemplate', 'event', 'columns')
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

        $notificationTemplate->event_id = $data['event'];
        $notificationTemplate->user_id_column = $data['user_id_column'];
        $notificationTemplate->channels = $data['channels'];
        $notificationTemplate->content_sms = $data['content_sms'];
        $notificationTemplate->content_email = $data['content_email'];
        $notificationTemplate->content_app = $data['content_app'];
        $notificationTemplate->content_telegram = $data['content_telegram'];
        $notificationTemplate->is_active = isset($data['is_active']);
        $notificationTemplate->save();

        return JsonResponse::success('اطلاعیه با موفقیت ذخیره شد.');
    }

    public function delete(NotificationTemplate $notificationTemplate)
    {
        $notificationTemplate->delete();

        return JsonResponse::success('اطلاعیه مورد نظر با موفقیت حذف شد.');
    }
}
