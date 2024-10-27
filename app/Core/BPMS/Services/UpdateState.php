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

use App\Core\BPMS\DTOs\StateDTO;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Mappers\StateMapper;

class UpdateState
{
    public function __construct(
        private readonly StateOrdinationService $assignment,
    ) {
    }

    public function execute(
        WorkflowState $workflowState,
        StateDTO $stateDTO
    ): WorkflowState {
        $state = StateMapper::entityMap($workflowState, $stateDTO);
        $state->save();

        $this->assignment->assignAllowedOwners($state, $stateDTO->allowedOwners);

        return $state;
    }
}
