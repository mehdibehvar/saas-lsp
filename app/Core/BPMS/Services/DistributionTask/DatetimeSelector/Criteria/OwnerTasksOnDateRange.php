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

namespace App\Core\BPMS\Services\DistributionTask\DatetimeSelector\Criteria;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class OwnerTasksOnDateRange implements CriteriaInterface
{
    public function __construct(
        private User $owner,
        private DateRange $dateRange
    ) {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        return $model
            ->where('owner_id', '=', $this->owner->id)
            ->whereHas('workflow', static function (Builder $query): void {
                $query->whereIn('type', [WorkflowType::SALES]);
            })
            ->onDateRange($this->dateRange)
        ;
    }
}
