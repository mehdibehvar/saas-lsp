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
        $userIds = [];
        switch ($type) {
            case 'positions':
                $position = Position::with('employees')->find($request->get('position_id'));
                $userIds = $position->employees->pluck('user_id')->toArray();
                break;
            case 'roles':
                $positions = Position::whereJsonContains('roles', (int)$request->get('role_id'))
                    ->whereJsonLength('roles', '>', 0)
                    ->get()
                    ->pluck('id')->toArray();
                $userIds = Employee::whereIn('position_id', $positions)
                    ->pluck('user_id')->toArray();
                break;
            case 'users':
                $userIds = $request->get('user_id');
                break;
        }

        $notificationMessage = $validator->only([
            'title',
            'channels',
            'content_sms',
            'content_mail',
            'content_app',
            'content_telegram',
            'payload',
        ]);

        $userIdsChunks = array_chunk($userIds, 100);

        foreach ($userIdsChunks as $chunk) {
            InstantNotificationJob::dispatch($chunk, $notificationMessage);
        }

        return JsonResponse::success('نوتیفیکیشن با موفقیت ذخیره شد.');
    }
}
