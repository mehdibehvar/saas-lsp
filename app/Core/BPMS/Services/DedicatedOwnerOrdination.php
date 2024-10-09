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

namespace App\Core\BPMS\Services;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowDedicatedOwner;
use App\Core\BPMS\Entities\WorkflowOrdination;
use App\Core\BPMS\Enums\WorkflowOrdinationType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DedicatedOwnerOrdination
{
    public function assign(
        Workflow $workflow,
        array $dedicatedOwners
    ): void {
        DB::beginTransaction();

        try {
            $this->cleanAssignments(
                $workflow,
                WorkflowOrdinationType::DedicatedOwnerCandidates
            );
            $syncData = $this->prepareSyncData($workflow, $dedicatedOwners);
            $this->insertDedicatedOwners($syncData);

            DB::commit();
        } catch (Throwable $exception) {
            DB::rollBack();
            Log::error($exception->getMessage(), compact('exception'));
        }
    }

    private function cleanAssignments(
        Workflow $workflow,
        WorkflowOrdinationType $type
    ): void {
        WorkflowOrdination::query()
            ->where('ordination_type', '=', $type->value)
            ->where('workflow_id', '=', $workflow->id)
            ->delete()
        ;
    }

    private function prepareSyncData(Workflow $workflow, array $dedicatedOwners): array
    {
        $syncData = [];
        foreach ($dedicatedOwners as $data) {
            if ($this->dataIsValid($data)) {
                continue;
            }
            list($entityType, $entityId) = explode(',', $data['entity']);
            foreach ($data['owners'] as $owner) {
                $workflowOrdinationId = $this->insertWorkflowOrdination($workflow->id, (int) $owner);
                $syncData[]           = [
                    'workflow_ordination_id' => $workflowOrdinationId,
                    'entity_type'            => $entityType,
                    'entity_id'              => $entityId,
                ];
            }
        }

        return $syncData;
    }

    private function insertWorkflowOrdination(int $workflowId, int $ownerId): int
    {
        return WorkflowOrdination::query()
            ->insertGetId(
                [
                    'workflow_id'     => $workflowId,
                    'user_id'         => $ownerId,
                    'ordination_type' => WorkflowOrdinationType::DedicatedOwnerCandidates,
                ]
            )
        ;
    }

    private function insertDedicatedOwners(array $syncData): void
    {
        DB::table(WorkflowDedicatedOwner::TABLE)
            ->insert($syncData)
        ;
    }

    private function dataIsValid(mixed $data): bool
    {
        return empty($data['owners']) || empty($data['entity']) || !str_contains($data['entity'], ',');
    }
}
