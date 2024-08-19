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

use App\Core\BPMS\Entities\Assignment;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\AssignmentType;
use Illuminate\Support\Facades\DB;

class WorkflowAssignment
{
    public function assignAllowedInitiators(
        Workflow $workflow,
        array $initiators
    ): void {
        $this->cleanAssignments(
            $workflow,
            AssignmentType::WorkflowAllowedInitiators
        );
        $syncData = $this->getSyncData(
            $workflow,
            AssignmentType::WorkflowAllowedInitiators,
            $initiators,
            'position_id',
        );

        $this->attach($syncData);
    }

    public function assignOwnerCandidates(
        Workflow $workflow,
        array $owners
    ): void {
        $this->cleanAssignments(
            $workflow,
            AssignmentType::WorkflowOwnerCandidates
        );
        $syncData = $this->getSyncData(
            $workflow,
            AssignmentType::WorkflowOwnerCandidates,
            $owners,
        );

        $this->attach($syncData);
    }

    public function assignDistributionManagers(
        Workflow $workflow,
        array $managers
    ): void {
        $this->cleanAssignments(
            $workflow,
            AssignmentType::WorkflowDistributionManagers
        );
        $syncData = $this->getSyncData(
            $workflow,
            AssignmentType::WorkflowDistributionManagers,
            $managers,
        );

        $this->attach($syncData);
    }

    public function assignAuthorizedImporters(
        Workflow $workflow,
        array $importers
    ): void {
        $this->cleanAssignments(
            $workflow,
            AssignmentType::WorkflowAuthorizedImporters
        );
        $syncData = $this->getSyncData(
            $workflow,
            AssignmentType::WorkflowAuthorizedImporters,
            $importers,
        );

        $this->attach($syncData);
    }

    public function cleanAssignments(
        Workflow $workflow,
        AssignmentType $type
    ): void {
        DB::table(Assignment::TABLE)
            ->where('type', '=', $type->value)
            ->where('workflow_id', '=', $workflow->id)
            ->delete()
        ;
    }

    private function getSyncData(
        Workflow $workflow,
        AssignmentType $type,
        array $foreignIds,
        string $foreignKey = 'user_id',
    ): array {
        $syncData = [];
        foreach ($foreignIds as $foreignId) {
            $syncData[] = [
                'type'        => $type->value,
                'workflow_id' => $workflow->id,
                $foreignKey   => $foreignId,
            ];
        }

        return $syncData;
    }

    private function attach(array $syncData): void
    {
        DB::table(Assignment::TABLE)
            ->insert($syncData)
        ;
    }
}
