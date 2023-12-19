<?php

namespace App\Core\Notify\Http\Controllers\API\V1\Client;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Log;
use App\Core\Notify\Criteria\Notification\InAppTypeCriteria;
use App\Core\Notify\Criteria\NotificationUser\ForUserCriteria;
use App\Core\Notify\Criteria\NotificationUser\HasNotErrorCriteria;
use App\Core\Notify\Criteria\NotificationUser\UnReadNotification;
use App\Core\Notify\Criteria\ReadStatusCriteria;
use App\Core\Notify\Criteria\SentStatusCriteria;
use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Enums\NotificationVisibility;
use App\Core\Notify\Http\Requests\Client\ReadAllNotificationRequest;
use App\Core\Notify\Http\Resources\API\V1\NotificationUserResource;
use App\Core\Notify\Repositories\NotificationUserRepository;
use App\Core\Notify\Services\NotificationsUserService\NotificationUserService;
use Prettus\Repository\Exceptions\RepositoryException;

class NotificationController
{
    public function __construct(
        private readonly NotificationUserRepository $notifUserRepository,
        private readonly NotificationUserService $notifUserService
    ) {
    }

    /**
     * Display a listing of the resource.
     *
     * @return AnonymousResourceCollection
     *
     * @throws RepositoryException
     */
    public function index()
    {
        $userNotifications = $this->notifUserRepository
            ->pushCriteria(ForUserCriteria::class)
            ->pushCriteria(HasNotErrorCriteria::class)
            ->pushCriteria(InAppTypeCriteria::class)
            ->pagination()
        ;

        return NotificationUserResource::collection($userNotifications);
    }

    public function read(int $notificationUserId)
    {
        try {
            $userNotifications = $this->notifUserRepository
                ->pushCriteria(ForUserCriteria::class)
                ->pushCriteria(SentStatusCriteria::class)
                ->pushCriteria(UnReadNotification::class)
                ->pushCriteria(InAppTypeCriteria::class)
                ->findById($notificationUserId)
            ;

            if (null === $userNotifications) {
                return JsonResponse::error('درخواست شما با خطا مواجه شد.');
            }

            /** @var NotificationUser $userNotifications */
            $userNotifications = $this->notifUserService->setReadStatus($userNotifications->id);

            return NotificationUserResource::make($userNotifications);
        } catch (Exception $exception) {
            Log::critical($exception->getMessage());

            return JsonResponse::error('درخواست شما با خطا مواجه شد.');
        }
    }

    public function readAll(ReadAllNotificationRequest $request)
    {
        $requestVisibility = $request->get('visibility');

        try {
            $this->notifUserRepository
                ->pushCriteria(ForUserCriteria::class)
                ->pushCriteria(UnReadNotification::class)
                ->pushCriteria(SentStatusCriteria::class)
                ->pushCriteria(InAppTypeCriteria::class)
                ->applyVisibilityCriteria(NotificationVisibility::from($requestVisibility))
                ->queryWithAppliesAndWithoutFilters()
                ->select('id')
                ->chunk(config('Notification.chunk_size'), function (Collection $notificationUserCollection): void {
                    /** @var NotificationUser $notificationUser */
                    foreach ($notificationUserCollection as $notificationUser) {
                        $this->notifUserService->setReadStatus($notificationUser->id);
                    }
                })
            ;

            $userNotifications = $this->notifUserRepository
                ->newQuery()
                ->pushCriteria(ForUserCriteria::class)
                ->pushCriteria(ReadStatusCriteria::class)
                ->applyVisibilityCriteria(NotificationVisibility::from($requestVisibility))
                ->with('notification')
                ->paginate()
            ;

            return NotificationUserResource::collection($userNotifications);
        } catch (Exception $exception) {
            Log::critical($exception->getMessage());

            return JsonResponse::error('درخواست شما با خطا مواجه شد.');
        }
    }
}
