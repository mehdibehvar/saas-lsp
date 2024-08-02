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

namespace App\Core\BPMS\Services\DistributionTask\OwnerSelector\Criteria;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Enums\StatePosition;
use Illuminate\Database\Eloquent\Builder;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class WithDoingTaskCount implements CriteriaInterface
{
    public function __construct(
        private DateRange $dateRange,
    ) {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        return $model
            ->withCount([
                'tasksToFollow as incoming_tasks_count' => function (Builder $query): void {
                    $query
                        ->whereHas('state', static function (Builder $query): void {
                            $query->whereIn('position', [StatePosition::Start, StatePosition::Middle]);
                        })
                        ->onDateRange($this->dateRange)
                    ;
                },
            ])
        ;
    }
}
