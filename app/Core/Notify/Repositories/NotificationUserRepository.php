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
use App\Core\Notify\Criteria\NotificationUser\RetryableNotificationUserCriteria;
use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Enums\NotificationUserStatus;
use App\Repositories\BaseRepository;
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
    public function allBeenSent(string $column, int $id): bool
    {
        return $this->newQuery()
            ->where($column, $id)
            ->whereNot('status', NotificationUserStatus::SENT)
            ->count() === 0;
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
}
