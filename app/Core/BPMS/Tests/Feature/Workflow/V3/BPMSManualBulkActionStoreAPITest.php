<?php

namespace App\Core\BPMS\Tests\Feature\Workflow\V3;

use App\Core\BPMS\Entities\ManualBulkAction as ManualBulkActionModel;
use App\Core\BPMS\Enums\ManualBulkAction;
use App\Core\BPMS\Tests\BulkActionProvider;
use App\Core\BPMS\Tests\WorkflowProvider;
use App\Core\User\Entities\User;
use Tests\APITestBase;

class BPMSManualBulkActionStoreAPITest extends APITestBase
{
    use WorkflowProvider;
    use BulkActionProvider;

    public function test_bulk_delete_action(): void
    {
        // Arrange
        $taskCount = 5;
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
        $response->assertOk();
        $this->assertEquals($taskCount, $workflow->tasks()->onlyTrashed()->count());
        $this->assertDatabaseHas((new ManualBulkActionModel())->getTable(), [
            'action' => ManualBulkAction::DeleteTask,
            'user_id' => $this->user->id,
            'workflow_id' => $workflow->id,
        ]);
    }

    public function test_bulk_change_state_action(): void
    {
        // Arrange
        $taskCount = 6;
        $stateCount = 3;
        [$workflow, $data] = $this->getDataAction(
            stateCount: $stateCount,
            taskCount: $taskCount,
            action: ManualBulkAction::ChangeStateTask,
        );
        $data['new_state_id'] = $workflow->states->random()->id;

        // Act
        $response = $this->actingAsAdmin()
            ->postJson($this->getRoute(), $data);

        // Assert
        $response->assertOk();
        $this->assertEquals(
            $taskCount,
            $workflow->tasks()->whereStateId($data['new_state_id'])->count()
        );
        $this->assertDatabaseHas((new ManualBulkActionModel())->getTable(), [
            'action' => ManualBulkAction::ChangeStateTask,
            'user_id' => $this->user->id,
            'workflow_id' => $workflow->id,
        ]);
    }

    public function test_bulk_change_owner_action(): void
    {
        // Arrange
        $taskCount = 6;
        $stateCount = 3;
        [$workflow, $data] = $this->getDataAction(
            stateCount: $stateCount,
            taskCount: $taskCount,
            action: ManualBulkAction::ChangeOwnerTask,
        );
        $this->setDistributionPlan($workflow);
        $workflow->save();
        $data['new_owners_id'] = User::factory()->count(3)->create()->pluck('id')->toArray();

        // Act
        $response = $this->actingAsAdmin()
            ->postJson($this->getRoute(), $data);

        // Assert
        $response->assertOk();
        $this->assertEquals(
            $taskCount,
            $workflow->tasks()->whereIn('owner_id', $data['new_owners_id'])->count()
        );
        $this->assertDatabaseHas((new ManualBulkActionModel())->getTable(), [
            'action' => ManualBulkAction::ChangeOwnerTask,
            'user_id' => $this->user->id,
            'workflow_id' => $workflow->id,
        ]);
    }

    public function test_export_action(): void
    {
        // Arrange
        $taskCount = 6;
        $stateCount = 3;
        [$workflow, $data] = $this->getDataAction(
            stateCount: $stateCount,
            taskCount: $taskCount,
            action: ManualBulkAction::ExportExcel,
            extraData: [
                'column' => ['mobile', 'full_name', 'email', 'entity_name'],
            ]
        );

        // Act
        $response = $this->actingAsAdmin()
            ->postJson($this->getRoute(), $data);

        // Assert
        $response->assertOk();
        $this->assertDatabaseHas((new ManualBulkActionModel())->getTable(), [
            'action' => ManualBulkAction::ExportExcel,
            'user_id' => $this->user->id,
            'workflow_id' => $workflow->id,
        ]);
    }

    private function getRoute(): string
    {
        return route('core.bpms.api.admin.v3.manual-bulk-action.store');
    }
}
