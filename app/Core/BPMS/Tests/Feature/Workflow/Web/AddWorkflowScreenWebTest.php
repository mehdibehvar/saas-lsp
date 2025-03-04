<?php

namespace App\Core\BPMS\Tests\Feature\Workflow\Web;

use App\Core\BPMS\Tests\WorkflowProvider;
use Tests\WebTestBase;

class AddWorkflowScreenWebTest extends WebTestBase
{
    use WorkflowProvider;

    public function test_displaying_add_workflow_page(): void
    {
        // Act
        $response = $this->actingAsAdmin()
            ->get($this->getRoute());

        // Asserts
        $response->assertOk();
    }

    private function getRoute(): string
    {
        return route('bpms.workflow.add');
    }
}
