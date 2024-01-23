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

namespace App\Core\Notify\Repositories;

use App\Core\Notify\Criteria\FailedStatusCriteria;
use App\Core\Notify\Criteria\Notification\PrivateVisibilityCriteria;
use App\Core\Notify\Criteria\Notification\PublicVisibilityCriteria;
use App\Core\Notify\Criteria\NotificationUser\RetryableNotificationUserCriteria;
use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Enums\NotificationVisibility;
use App\Core\Notify\Services\Notifications\Contracts\BaseNotificationTemplate;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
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

    public function setTemplate(int $notificationUserId, BaseNotificationTemplate $template): NotificationUser
    {
        return $this->update([
            'template' => $template,
        ], $notificationUserId);
    }
}
