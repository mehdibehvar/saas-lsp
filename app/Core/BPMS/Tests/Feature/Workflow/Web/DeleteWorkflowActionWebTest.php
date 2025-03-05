<?php

namespace App\Core\BPMS\Tests\Feature\Workflow\Web;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Tests\WorkflowProvider;
use Tests\WebTestBase;

class DeleteWorkflowActionWebTest extends WebTestBase
{
    use WorkflowProvider;

    public function test_delete_workflow_successfully(): void
    {
        // Arrange
        $workflow = $this->provideWorkflow();

        // Act
        $response = $this->actingAsAdmin()
            ->post($this->getRoute($workflow));

        // Asserts
        $response->assertOk();
        $workflow->refresh();
        $this->assertNotNull($workflow->deleted_at);
    }

    private function getRoute(Workflow $workflow): string
    {
        return route('bpms.workflow.delete', $workflow->id);
    }
}
