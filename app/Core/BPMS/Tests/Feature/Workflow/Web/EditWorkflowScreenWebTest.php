<?php

namespace App\Core\BPMS\Tests\Feature\Workflow\Web;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Tests\WorkflowProvider;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Testing\TestResponse;
use Tests\WebTestBase;

class EditWorkflowScreenWebTest extends WebTestBase
{
    use WorkflowProvider;

    public function test_displaying_edit_page(): void
    {
        // Arrange
        $workflow = $this->provideWorkflow();

        // Act
        $response = $this->actingAsAdmin()
            ->get($this->getRoute($workflow));

        // Asserts
        $this->assertDisplay($response, $workflow);
    }

    public function test_displaying_edit_page_with_complete_workflow(): void
    {
        // Arrange
        $workflow = $this->provideWorkflow(
            stateCount: 3,
            clientVariablesCount: 2,
        );
        $this->setDistributionPlan($workflow);
        $initiators = Position::factory()
            ->hasEmployees()
            ->count(5)
            ->create();
        $this->setAllowedInitiators(
            $workflow,
            $initiators->pluck('id')->toArray()
        );

        // Act
        $response = $this->actingAsAdmin()
            ->get($this->getRoute($workflow));

        // Asserts
        $this->assertDisplay($response, $workflow);
        foreach ($workflow->states as $state) {
            $response->assertSee($state->name_fa);
            $response->assertSee($state->name_en);
        }
        foreach ($workflow->variables as $variable) {
            $response->assertSee($variable->name_fa);
            $response->assertSee($variable->name_en);
        }
    }

    private function getRoute(Workflow $workflow): string
    {
        return route('bpms.workflow.edit', $workflow->id);
    }

    public function assertDisplay(TestResponse $response, Workflow $workflow): void
    {
        $response->assertOk();
        $response->assertDontSee(
            trans('bpms::view.workflow_data_not_exists')
        );
        $response->assertSee($workflow->name_fa);
        $response->assertSee($workflow->name_en);
    }
}
