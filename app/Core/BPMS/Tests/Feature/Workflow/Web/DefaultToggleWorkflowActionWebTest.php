<?php

namespace App\Core\BPMS\Tests\Feature\Workflow\Web;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Tests\WorkflowProvider;
use Tests\WebTestBase;

class DefaultToggleWorkflowActionWebTest extends WebTestBase
{
    use WorkflowProvider;

    public function test_workflow_default_toggle_works_correctly(): void
    {
        // Arrange
        $workflow = $this->provideWorkflow(
            workflowData: ['is_default' => false]
        );

        // Act
        $response = $this->actingAsAdmin()
            ->post($this->getRoute($workflow));

        // Asserts
        $response->assertOk();
        $workflow->refresh();
        $this->assertTrue($workflow->is_default);
    }

    public function test_default_workflow_when_already_default(): void
    {
        // Arrange
        $workflow = $this->provideWorkflow(
            workflowData: ['is_default' => true]
        );

        // Act
        $response = $this->actingAsAdmin()
            ->post($this->getRoute($workflow));

        // Asserts
        $response->assertUnprocessable();
        $this->assertEquals(
            trans('bpms::error-messages.workflow_toggle_default_failed', [
                'type' => $workflow->type->toPersian(),
            ]),
            $response->json('message')
        );
        $workflow->refresh();
        $this->assertTrue($workflow->is_default);
    }

    private function getRoute(Workflow $workflow): string
    {
        return route('bpms.workflow.toggleDefault', $workflow->id);
    }
}
