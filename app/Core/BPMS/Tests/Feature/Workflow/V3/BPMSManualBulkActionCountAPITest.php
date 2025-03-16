<?php

namespace App\Core\BPMS\Tests\Feature\Workflow\V3;

use App\Core\BPMS\Enums\ManualBulkAction;
use App\Core\BPMS\Tests\BulkActionProvider;
use App\Core\BPMS\Tests\WorkflowProvider;
use Tests\APITestBase;

class BPMSManualBulkActionCountAPITest extends APITestBase
{
    use WorkflowProvider;
    use BulkActionProvider;

    public function test_it_counts_tasks_correctly(): void
    {
        // Arrange
        $taskCount = 4;
        $stateCount = 2;
        [$workflow, $data] = $this->getDataAction(
            stateCount: $stateCount,
            taskCount: $taskCount,
            action: ManualBulkAction::DeleteTask
        );

        // Act
        $response = $this->actingAsAdmin()
            ->postJson($this->getRoute(), $data);

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertEquals($taskCount, $response->json('result.count'));
    }

    private function getRoute(): string
    {
        return route('core.bpms.api.admin.v3.manual-bulk-action.count');
    }
}
