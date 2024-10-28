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

namespace App\Core\BPMS\Utilities;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowOrdination;
use App\Core\BPMS\Enums\WorkflowOrdinationType;
use App\Models\Contracts\BaseModelContract;
use Illuminate\Contracts\Database\Eloquent\Builder;

class DedicatedOwner
{
    public static function find(Workflow $workflow, ?BaseModelContract $entity): array
    {
        if (null === $entity) {
            return [];
        }

        return WorkflowOrdination::query()
            ->where('workflow_id', '=', $workflow->id)
            ->where('ordination_type', '=', WorkflowOrdinationType::DedicatedOwnerCandidates)
            ->whereHas('dedicatedOwners', static function (Builder $query) use ($entity): void {
                $query->where('entity_id', '=', $entity->id)
                    ->where('entity_type', '=', $entity->getMorphClass())
                ;
            })
            ->pluck('user_id')
            ->toArray()
        ;
    }
}
