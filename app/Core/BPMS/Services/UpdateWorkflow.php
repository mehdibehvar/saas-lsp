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

use App\Core\BPMS\DTOs\WorkflowDTO;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Mappers\WorkflowMapper;

class UpdateWorkflow
{
    public function __construct(
        private readonly WorkflowOrdinationService $assignment,
    ) {
    }

    public function execute(Workflow $workflow, WorkflowDTO $workflowData): Workflow
    {
        $workflow = WorkflowMapper::entityMap($workflow, $workflowData);
        $workflow->save();

        $this->assignment
            ->assignAllowedInitiators($workflow, $workflowData->allowedInitiators)
        ;

        return $workflow;
    }
}
