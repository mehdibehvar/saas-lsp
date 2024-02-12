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
use App\Modules\CMS\Entities\HookDownload;

class HookBatch implements Batch
{
    public function findUserIds(array $ids): array
    {
        return HookDownload::query()
            ->select(['user_id'])
            ->whereIn('hook_id', $ids)
            ->distinct()
            ->pluck('user_id')
            ->toArray()
        ;
    }
}
