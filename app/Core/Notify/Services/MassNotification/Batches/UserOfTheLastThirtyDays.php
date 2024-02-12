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

namespace App\Core\Notify\Services\MassNotification\Batches;

use App\Core\Notify\Services\MassNotification\Contracts\Batch;
use App\Core\User\Entities\User;

class UserOfTheLastThirtyDays implements Batch
{
    public function findUserIds(array $ids): array
    {
        return User::query()
            ->select(['id'])
            ->whereDate('created_at', '>=', now()->subDays(30))
            ->distinct()
            ->pluck('id')
            ->toArray()
        ;
    }
}
