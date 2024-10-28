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

namespace App\Core\BPMS\Repositories;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowDedicatedOwner;
use App\Core\BPMS\Entities\WorkflowOrdination;
use App\Core\BPMS\Enums\WorkflowOrdinationType;
use App\Repositories\BaseRepository;
use Illuminate\Support\Collection;

class DedicatedOwnerRespository extends BaseRepository
{
    protected $fieldSearchable = [
        'workflow_ordination_id' => '=',
        'entity_type'            => '=',
        'entity_id'              => '=',
    ];

    public function model()
    {
        return WorkflowDedicatedOwner::class;
    }

    public function getDedicatedOwnersWithOrdinations(Workflow $workflow): Collection
    {
        $ordinationTable      = (new WorkflowOrdination())->getTable();
        $dedicatedOwnersTable = WorkflowDedicatedOwner::TABLE;

        return WorkflowDedicatedOwner::query()
            ->join(
                $ordinationTable,
                "{$dedicatedOwnersTable}.workflow_ordination_id",
                '=',
                "{$ordinationTable}.id"
            )
            ->where("{$ordinationTable}.workflow_id", '=', $workflow->id)
            ->where(
                "{$ordinationTable}.ordination_type",
                '=',
                WorkflowOrdinationType::DedicatedOwnerCandidates
            )
            ->select(
                [
                    "{$dedicatedOwnersTable}.workflow_ordination_id",
                    "{$dedicatedOwnersTable}.entity_type",
                    "{$dedicatedOwnersTable}.entity_id",
                    "{$ordinationTable}.workflow_id",
                    "{$ordinationTable}.user_id",
                ]
            )
            ->with([
                'entity',
                'workflowOrdination.user:id,display_name,real_name',
            ])
            ->get()
        ;
    }
}
