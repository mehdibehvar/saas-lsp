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

use App\Core\BPMS\Entities\StateOrdination;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\StateOrdinationType;

class StateOrdinationService
{
    public function assignAllowedOwners(
        WorkflowState $state,
        array $allowedOwners
    ): void {
        $this->cleanAssignments(
            $state,
            StateOrdinationType::AllowedOwners,
        );
        $syncData = $this->getSyncData(
            $state,
            StateOrdinationType::AllowedOwners,
            $allowedOwners,
            'position_id',
        );

        $this->attach($syncData);
    }

    public function cleanAssignments(
        WorkflowState $state,
        StateOrdinationType $type
    ): void {
        StateOrdination::query()
            ->where('ordination_type', '=', $type->value)
            ->where('state_id', '=', $state->id)
            ->delete()
        ;
    }

    private function getSyncData(
        WorkflowState $state,
        StateOrdinationType $type,
        array $foreignIds,
        string $foreignKey = 'user_id',
    ): array {
        $syncData = [];
        foreach ($foreignIds as $foreignId) {
            $syncData[] = [
                'ordination_type' => $type->value,
                'state_id'  => $state->id,
                $foreignKey => $foreignId,
            ];
        }

        return $syncData;
    }

    private function attach(array $syncData): void
    {
        StateOrdination::query()
            ->insert($syncData)
        ;
    }
}
