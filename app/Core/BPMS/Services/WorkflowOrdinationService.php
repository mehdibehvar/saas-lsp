<?php

declare(strict_types=1);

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

use App\Core\BPMS\Entities\WorkflowDedicatedOwner;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowOrdination;
use App\Core\BPMS\Enums\WorkflowOrdinationType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WorkflowOrdinationService
{
    public function assignAllowedInitiators(
        Workflow $workflow,
        array    $initiators
    ): void {
        $this->cleanAssignments(
            $workflow,
            WorkflowOrdinationType::AllowedInitiators
        );
        $syncData = $this->getSyncData(
            $workflow,
            WorkflowOrdinationType::AllowedInitiators,
            $initiators,
            'position_id',
        );

        $this->attach($syncData);
    }

    public function assignOwnerCandidates(
        Workflow $workflow,
        array    $owners
    ): void {
        $this->cleanAssignments(
            $workflow,
            WorkflowOrdinationType::OwnerCandidates
        );
        $syncData = $this->getSyncData(
            $workflow,
            WorkflowOrdinationType::OwnerCandidates,
            $owners,
        );

        $this->attach($syncData);
    }

    public function assignDistributionManagers(
        Workflow $workflow,
        array    $managers
    ): void {
        $this->cleanAssignments(
            $workflow,
            WorkflowOrdinationType::DistributionManagers
        );
        $syncData = $this->getSyncData(
            $workflow,
            WorkflowOrdinationType::DistributionManagers,
            $managers,
        );

        $this->attach($syncData);
    }

    public function assignAuthorizedImporters(
        Workflow $workflow,
        array    $importers
    ): void {
        $this->cleanAssignments(
            $workflow,
            WorkflowOrdinationType::AuthorizedImporters
        );
        $syncData = $this->getSyncData(
            $workflow,
            WorkflowOrdinationType::AuthorizedImporters,
            $importers,
        );

        $this->attach($syncData);
    }

    private function cleanAssignments(
        Workflow               $workflow,
        WorkflowOrdinationType $type
    ): void {
        WorkflowOrdination::query()
            ->where('ordination_type', '=', $type->value)
            ->where('workflow_id', '=', $workflow->id)
            ->delete();
    }

    private function getSyncData(
        Workflow               $workflow,
        WorkflowOrdinationType $type,
        array                  $foreignIds,
        string                 $foreignKey = 'user_id',
    ): array {
        $syncData = [];
        foreach ($foreignIds as $foreignId) {
            $syncData[] = [
                'ordination_type' => $type->value,
                'workflow_id' => $workflow->id,
                $foreignKey => $foreignId,
            ];
        }

        return $syncData;
    }

    private function attach(array $syncData): void
    {
        WorkflowOrdination::query()
            ->insert($syncData);
    }
}
