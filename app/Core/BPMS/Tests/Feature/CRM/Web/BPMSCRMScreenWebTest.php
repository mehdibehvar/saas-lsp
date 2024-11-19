<?php

namespace App\Core\BPMS\Tests\Feature\CRM\Web;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\WebTestBase;

class BPMSCRMScreenWebTest extends WebTestBase
{
    use WithFaker;

    /**
     * @test
     */
    public function crm_screen_shows_expected_content(): void
    {
        // Arrange
        $workflow = $this->workflowProvider();

        // Act
        $response = $this->actingAsAdmin()
            ->get($this->getRoute($workflow));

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

    private function workflowProvider(): Workflow
    {
        $workflow = Workflow::factory()
            ->forCreator()
            ->create();

        /** @var \Illuminate\Support\Collection $states */
        $states = WorkflowState::factory()
            ->state(
                [
                    'workflow_id' => $workflow->id,
                ]
            )
            ->count(3)
            ->create();

        Task::factory()
            ->state(function () use ($workflow, $states) {
                return [
                    'workflow_id' => $workflow->id,
                    'state_id' => $states->random()->id
                ];
            })
            ->count(12)
            ->create();

        return $workflow;
    }

    private function getRoute(Workflow $workflow): string
    {
        return route(
            'bpms.workflow.screen',
            [
                'workflow' => $workflow->id,
                'showAny' => 1,
            ]
        );
    }
}
