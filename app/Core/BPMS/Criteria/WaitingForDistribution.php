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

namespace App\Core\BPMS\Criteria;

use App\Core\BPMS\Enums\StatePosition;
use Illuminate\Database\Eloquent\Builder;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class WaitingForDistribution implements CriteriaInterface
{
    public function __construct(
        private int $workflowId
    ) {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        return $model
            ->where('workflow_id', '=', $this->workflowId)
            ->whereHas('state', static function (Builder $query): void {
                $query->whereIn('position', [StatePosition::Start, StatePosition::Middle]);
            })
            ->where(static function (Builder $query): void {
                $query->whereNull('owner_id')
                    ->orWhereNull('next_followup_date')
                ;
            })
        ;
    }
}
