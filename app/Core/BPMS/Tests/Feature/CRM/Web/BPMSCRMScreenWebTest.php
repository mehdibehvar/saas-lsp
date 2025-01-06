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
use App\Core\BPMS\Tests\WorkflowProvider;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Collection;
use Tests\WebTestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class BPMSCRMScreenWebTest extends WebTestBase
{
    use WithFaker;
    use WorkflowProvider;

    public function testCrmScreenShowsExpectedContent(): void
    {
        // Arrange
        $workflow = $this->provideWorkflow(
            stateCount: 3,
            taskCount: 12,
            clientVariablesCount: 1
        );

        // Act
        $response = $this->actingAsAdmin()
            ->get($this->getRoute($workflow))
        ;

        // Assert
        $response->assertOk();
        foreach ($workflow->states as $state) {
            $response->assertSee($state->name_fa);
        }
        foreach ($workflow->tasks as $task) {
            $response->assertSee($task->full_name);
            $response->assertSee($task->mobile);
        }
    }

    private function getRoute(Workflow $workflow): string
    {
        return route(
            'bpms.workflow.screen',
            [
                'workflow' => $workflow->id,
                'showAny'  => 1,
            ]
        );
    }
}
