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

use App\Core\BPMS\Enums\StatePosition;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class WithDelayedTaskCount implements CriteriaInterface
{
    public function apply($model, RepositoryInterface $repository)
    {
        return $model
            ->withCount([
                'tasksToFollow as delayed_tasks_count' => static function (Builder $query): void {
                    // To include delayed tasks
                    $query
                        ->whereHas('state', static function (Builder $query): void {
                            $query->whereIn('position', [StatePosition::Start, StatePosition::Middle]);
                        })
                        ->lessThanDate(now())
                    ;
                },
            ])
        ;
    }
}
