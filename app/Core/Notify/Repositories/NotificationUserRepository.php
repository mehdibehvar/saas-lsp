<?php

namespace App\Core\Notify\Repositories;

use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use App\Core\Notify\Criteria\FailedStatusCriteria;
use App\Core\Notify\Criteria\Notification\PrivateVisibilityCriteria;
use App\Core\Notify\Criteria\Notification\PublicVisibilityCriteria;
use App\Core\Notify\Criteria\NotificationUser\RetryableNotificationUserCriteria;
use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Enums\NotificationVisibility;
use Prettus\Repository\Exceptions\RepositoryException;

class NotificationUserRepository extends BaseRepository
{
    private array $filters = [
        'notification.visibility',
        'notification.type',
        'status',
    ];

    private array $sorts = [
        'notification.visibility',
        'type',
        'status',
    ];

    public function model(): string
    {
        return NotificationUser::class;
    }

    /**
     * @throws RepositoryException
     */
    public function getStatusesOfPublicNotification(int|string $notificationId): array|Collection
    {
        return $this->newQuery()
            ->queryWithAppliesAndWithoutFilters()
            ->where('notification_id', $notificationId)
            ->selectRaw(DB::raw('status, count(*) as totalInThisStatus'))
            ->groupBy('status')
            ->orderBy('status')
            ->get()
        ;
    }

    /**
     * @throws RepositoryException
     */
    public function getRetryableFailedNotification()
    {
        return $this
            ->pushCriteria(RetryableNotificationUserCriteria::class)
            ->pushCriteria(FailedStatusCriteria::class)
            ->with(['notification'])
            ->queryWithAppliesAndWithoutFilters()
        ;
    }

    /**
     * @throws RepositoryException
     */
    public function applyVisibilityCriteria(NotificationVisibility $visibility): self
    {
        match ($visibility) {
            NotificationVisibility::PRIVATE => $this->pushCriteria(PrivateVisibilityCriteria::class),
            NotificationVisibility::PUBLIC  => $this->pushCriteria(PublicVisibilityCriteria::class)
        };

        return $this;
    }
}
