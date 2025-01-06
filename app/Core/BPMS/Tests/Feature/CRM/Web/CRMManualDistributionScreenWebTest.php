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

namespace App\Core\BPMS\Tests\Feature\CRM\Web;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Tests\WorkflowProvider;
use Illuminate\Support\Arr;
use Tests\WebTestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class CRMManualDistributionScreenWebTest extends WebTestBase
{
    use WorkflowProvider;

    public function test_displaying_undistributed_tasks_on_screen(): void
    {
        // Arrange
        $workflow = $this->provideWorkflow(
            workflowData: ['type' => WorkflowType::Crm],
        );
        $states = WorkflowState::factory()
            ->state(fn() => [
                'workflow_id' => $workflow->id,
                'position' => Arr::random([StatePosition::Start, StatePosition::Middle])
            ])
            ->count(2)
            ->create();
        /** @var Task[] $undistributedTasks*/
        $undistributedTasks = Task::factory()
            ->state(fn() => [
                'workflow_id' => $workflow->id,
                'next_followup_date' => null,
                'owner_id' => null,
                'state_id' => $states->random()->getKey()
            ])
            ->count(3)
            ->create();

        // Act
        $response = $this->actingAsAdmin()
            ->get($this->getRoute($workflow))
        ;

        // Asserts
        $response->assertOk();
        foreach ($undistributedTasks as $task) {
            $response->assertSee($task->full_name);
            $response->assertSee($task->mobile);
        }
    }

    private function getRoute(Workflow $workflow): string
    {
        return route(
            'bpms.workflow.manualDistributionScreen',
            [
                'workflow' => $workflow->id,
            ]
        );
    }
}
