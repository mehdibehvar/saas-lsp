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

use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Entities\NotificationItem;
use App\Repositories\BaseRepository;

class NotificationItemRepository extends BaseRepository
{
    private array $filters = [
        'channel',
    ];

    public function model(): string
    {
        return NotificationItem::class;
    }
}
