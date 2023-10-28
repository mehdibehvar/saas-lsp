<?php

namespace App\Core\Notification\Http\Controllers\API\V1;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Notification\Entities\LaravelNotification;
use App\Core\Notification\Http\Resources\API\V1\NotificationIndexResource;
use App\Core\User\Facades\UserService;
use Illuminate\Routing\Controller;

class NotificationController extends Controller
{
    public function index()
    {
        $user = UserService::user();

        $query = LaravelNotification::query()
            ->where('notifiable_type', '=', $user->getMorphClass())
            ->where('notifiable_id', '=', $user->id)
            ->orderBy('read_at');

        $notifications = $query->paginate();
        $notificationUnReadCount = $query->whereNull('read_at')->count();

        $data = NotificationIndexResource::collection($notifications)->additional(['unread_count' => $notificationUnReadCount]);

        return JsonResponse::success('اطلاعات با موفقیت دریافت شد.', $data);
    }

    public function readAll()
    {
        $user = UserService::user();

        LaravelNotification::query()
            ->where('notifiable_type', '=', $user->getMorphClass())
            ->where('notifiable_id', '=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return JsonResponse::success('نوتیفیکشن‌ها دیده شد.');
    }
}