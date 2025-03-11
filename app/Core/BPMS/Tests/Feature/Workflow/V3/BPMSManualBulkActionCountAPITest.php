<?php

namespace App\Core\BPMS\Tests\Feature\Workflow\V3;

use App\Core\BPMS\Enums\ManualBulkAction;
use App\Core\BPMS\Tests\WorkflowProvider;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use Tests\APITestBase;

class BPMSManualBulkActionCountAPITest extends APITestBase
{
    use WorkflowProvider;

    public function test_it_counts_tasks_correctly(): void
    {
        // Arrange
        $owner = User::factory()->create();
        $product = Product::factory()->create();
        $nextFollowupDate = now()->addHours(5);
        $taskCount = 10;
        $workflow = $this->provideWorkflow(
            stateCount: 3,
            taskCount: $taskCount,
            taskData: [
                        'owner_id' => $owner->id,
                        'entity_type' => $product->getMorphClass(),
                        'entity_id' => $product->id,
                        'next_followup_date' => $nextFollowupDate,
                        ]
        );
        $data = [
            'action' => ManualBulkAction::DeleteTask->name,
            'workflow_id' => $workflow->id,
            'states_id' => $workflow->states->pluck('id')->toArray(),
            'entities_type' => [$product->getMorphClass()],
            'entities_id' => [$product->id],
            'owners_id' => [$owner->id],
            'followup_start_date' => $nextFollowupDate->subDay()->format('Y-m-d'),
            'followup_end_date'   => $nextFollowupDate->addDays(2)->format('Y-m-d'),
        ];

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
