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

namespace App\Core\Notify\Criteria\NotificationUser;

use App\Models\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class RetryableNotificationUserCriteria implements CriteriaInterface
{
    /**
     * Apply criteria in query repository.
     *
     * @param BaseModel $model
     */
    public function apply($model, RepositoryInterface $repository): mixed
    {
        return $model
            ->whereRelation('notification', 'last_try_time', '>=', Carbon::now())
            ->where(static function (Builder $query): void {
                $query->whereNull('send_at')
                    ->orWhere('send_at', '<=', now())
                ;
            })
        ;
    }
}
