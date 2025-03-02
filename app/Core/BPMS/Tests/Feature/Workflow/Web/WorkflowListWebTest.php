<?php

namespace App\Core\BPMS\Tests\Feature\Workflow\Web;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Tests\WorkflowProvider;
use Tests\WebTestBase;

class WorkflowListWebTest extends WebTestBase
{
    use WorkflowProvider;

    public function test_workflow_list_has_been_displayed(): void
    {
        // Arrange
        $workflows = Workflow::factory()->count(5)->create();

        // Act
        $response = $this->actingAsAdmin()
            ->get($this->getRoute());

        // Asserts
        $response->assertOk();
        foreach ($workflows as $workflow) {
            $response->assertSee($workflow->name_fa);
            $response->assertSee($workflow->name_en);
        }
    }

    private function getRoute(): string
    {
        return route('bpms.workflow.list');
    }
}
