<?php

namespace App\Core\BPMS\Tests\Feature\Workflow\Web;

use App\Core\BPMS\Tests\WorkflowProvider;
use Tests\WebTestBase;

class CreateWorkflowScreenWebTest extends WebTestBase
{
    use WorkflowProvider;

    public function test_displaying_create_page(): void
    {
        // Act
        $response = $this->actingAsAdmin()
            ->get($this->getRoute());

        // Asserts
        $response->assertOk();
        $response->assertSee(
            trans('bpms::view.workflow_data_not_exists')
        );
    }

    private function getRoute(): string
    {
        return route('bpms.workflow.add');
    }
}
