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

namespace App\Core\BPMS\Tests;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;

trait WorkflowProvider
{
    private function provideWorkflow(
        int $stateCount = 0,
        int $taskCount = 0,
        int $clientVariablesCount = 1,
        array $workflowStates = []
    ): Workflow {
        $workflow = Workflow::factory()
            ->forCreator()
            ->state($workflowStates)
            ->hasVariables(
                $clientVariablesCount,
                [
                    'display_in_client_form' => true,
                    'validation' => 'nullable'
                ]
            )
            ->hasVariables(
                1,
                [
                    'display_in_client_form' => false,
                ]
            )
            ->create();

        if ($stateCount > 0) {
            /** @var Collection $states */
            $states = WorkflowState::factory()
                ->state([
                            'workflow_id' => $workflow->id,
                        ])
                ->count($stateCount)
                ->create();
        }

        if ($taskCount > 0) {
            Task::factory()
                ->state(function () use ($workflow, $states) {
                    return [
                        'workflow_id' => $workflow->id,
                        'state_id'    => $states->random()->id,
                    ];
                })
                ->count($taskCount)
                ->create();
        }

        return $workflow;
    }

}
