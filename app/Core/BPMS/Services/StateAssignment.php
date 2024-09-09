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
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\AssignmentType;
use Illuminate\Support\Facades\DB;

class StateAssignment
{
    public function assignAllowedOwners(
        WorkflowState $state,
        array $allowedOwners
    ): void {
        $this->cleanAssignments(
            $state,
            AssignmentType::StateAllowedOwners,
        );
        $syncData = $this->getSyncData(
            $state,
            AssignmentType::StateAllowedOwners,
            $allowedOwners,
            'position_id',
        );

        $this->attach($syncData);
    }

    public function cleanAssignments(
        WorkflowState $state,
        AssignmentType $type
    ): void {
        DB::table(Assignment::TABLE)
            ->where('type', '=', $type->value)
            ->where('state_id', '=', $state->id)
            ->delete()
        ;
    }

    private function getSyncData(
        WorkflowState $state,
        AssignmentType $type,
        array $foreignIds,
        string $foreignKey = 'user_id',
    ): array {
        $syncData = [];
        foreach ($foreignIds as $foreignId) {
            $syncData[] = [
                'type'      => $type->value,
                'state_id'  => $state->id,
                $foreignKey => $foreignId,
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
