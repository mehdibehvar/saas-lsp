<?php

namespace App\Core\Notification\Http\Controllers;

use App\Core\Access\Entities\Role;
use App\Core\Notification\Jobs\InstantNotificationJob;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Notification\Validators\NotificationInstantValidator;
use App\Core\Notification\Validators\NotificationMessageValidator;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class NotificationInstantController extends Controller
{

    public function add()
    {
        $positions = Position::select(['id', 'name_fa', 'name_en'])->get();
        $roles = Role::select(['id', 'name_fa', 'name_en'])->get();
        return WebResponse::view('modules.core.notification.instant-form', get_defined_vars());
    }

    public function create(Request $request)
    {
        $validator = NotificationInstantValidator::validateOrFail($request->all());
        $type = $request->get('type');
        $notificationMessage = $validator->only([
            'title',
            'channels',
            'content_sms',
            'content_mail',
            'content_app',
            'content_telegram',
            'payload',
        ]);

        switch ($type) {
            case 'positions':
                Employee::where('position_id', $request->get('position_id'))->chunkById(100, function ($employees) use ($notificationMessage) {
                    $userIds = $employees->pluck('user_id')->toArray();
                    InstantNotificationJob::dispatch($userIds, $notificationMessage);
                });
                break;
            case 'users':
                $userIds = $request->get('user_id');
                InstantNotificationJob::dispatch($userIds, $notificationMessage);
                break;
        }

        return JsonResponse::success('نوتیفیکیشن با موفقیت ذخیره شد.');
    }
}
