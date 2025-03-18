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
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Services\WorkflowOrdinationService;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Arr;

trait WorkflowProvider
{
    protected function provideWorkflow(
        int   $stateCount = 0,
        int   $taskCount = 0,
        int   $clientVariablesCount = 0,
        int   $followupCount = 0,
        array $workflowData = [],
        array $taskData = [],
        \Closure|Sequence|array $stateData = [],
        \Closure|Sequence|array $followupData = [],
    ): Workflow {
        $workflow = Workflow::factory()
            ->forCreator()
            ->state($workflowData)
            ->hasVariables(
                $clientVariablesCount,
                [
                    'display_in_client_form' => true,
                    'validation' => 'nullable',
                ]
            )
            ->hasVariables(
                1,
                [
                    'display_in_client_form' => false,
                    'validation' => 'nullable',
                ]
            )
            ->hasStates($stateCount, empty($stateData) ? $this->defaultStateData() : $stateData)
            ->create();

        if ($taskCount > 0) {
            Task::factory()
                ->state(fn() => array_merge(
                    [
                        'workflow_id' => $workflow->id,
                        'state_id' => $workflow->states->random()->id ?? null,
                    ],
                    $taskData
                ))
                ->hasFollowups($followupCount, $followupData)
                ->count($taskCount)
                ->create();
        }

        return $workflow;
    }

    public function defaultStateData(): Sequence
    {
        $cases = StatePosition::cases();

        return new Sequence(
            fn ($sequence) => [
                'position' => $cases[$sequence->index] ?? Arr::random($cases),
            ]
        );
    }

    protected function setDistributionPlan(Workflow $workflow): void
    {
        $workflow->distribution_plan = [
            "hours" => [
                "friday" => [
                    "end" => null,
                    "start" => null,
                ],
                "monday" => [
                    "end" => "17",
                    "start" => "9",
                    "status" => "1",
                ],
                "sunday" => [
                    "end" => "17",
                    "start" => "9",
                    "status" => "1",
                ],
                "tuesday" => [
                    "end" => "17",
                    "start" => "9",
                    "status" => "1",
                ],
                "saturday" => [
                    "end" => "17",
                    "start" => "9",
                    "status" => "1",
                ],
                "thursday" => [
                    "end" => "14",
                    "start" => "9",
                    "status" => "1",
                ],
                "wednesday" => [
                    "end" => "17",
                    "start" => "9",
                    "status" => "1",
                ],
            ],
            "owner_selector" => "manual",
            "max_hourly_task" => "0",
            "datetime_selector" => "in_the_moment",
            "propagation_delay" => "0",
            "redistribution_per_hour" => "0",
        ];
    }

    protected function setAllowedInitiators(Workflow $workflow, array $allowedInitiators): void
    {
        $assignment = resolve(WorkflowOrdinationService::class);
        $assignment
            ->assignAllowedInitiators($workflow, $allowedInitiators)
        ;
    }

    private function createOwner(string $positionName = 'crm_expert'): User
    {
        return User::factory()
            ->verified()
            ->withPosition($positionName)
            ->create();
    }
}
