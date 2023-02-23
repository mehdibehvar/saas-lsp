<?php

namespace App\Core\Notification\Http\Controllers;

use App\Core\Event\Utilities\EventUtil;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Notification\Http\Filters\NotificationTemplateFilter;
use App\Core\NotificationTemplate\Entities\NotificationTemplate;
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

        return WebResponse::appView('module.core.notification.form');
    }

    public function edit(NotificationTemplate $notificationTemplate)
    {
    }

    public function createOrUpdate(NotificationTemplate $notificationTemplate, Request $request)
    {
    }

    public function delete(NotificationTemplate $notificationTemplate)
    {
    }
}
