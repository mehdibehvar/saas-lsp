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

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use Illuminate\Database\Eloquent\Builder;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class LastFollowerCriteria implements CriteriaInterface
{
    public function __construct(
        private Task $task,
        private array $ownerCandidates,
    ) {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        return $model
            ->where('type', '=', [FollowupType::Followup->value])
            ->whereIn('created_by', $this->ownerCandidates)
            ->whereHas('task', function (Builder $query): void {
                $query
                    ->where('id', '!=', $this->task->id)
                    ->when(null !== $this->task->owner_id, function (Builder $query): void {
                        $query->where('owner_id', '!=', $this->task->owner_id);
                    })
                    ->where(function (Builder $query): void {
                        $query
                            ->orWhere(function (Builder $query): void {
                                $query->whereNotNull('user_id')
                                    ->where('user_id', '=', $this->task->user_id)
                                ;
                            })
                            ->orWhere(function (Builder $query): void {
                                $query->whereNotNull('mobile')
                                    ->where('mobile', '=', $this->task->mobile)
                                ;
                            })
                            ->orWhere(function (Builder $query): void {
                                $query->whereNotNull('email')
                                    ->where('email', '=', $this->task->email)
                                ;
                            })
                        ;
                    })
                ;
            })
            ->orderByDesc('created_at');
    }
}
