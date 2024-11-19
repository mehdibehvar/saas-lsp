<?php

namespace App\Core\BPMS\Tests\Feature\Workflow\V1;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Tests\WorkflowProvider;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\APITestBase;
use Tests\APITestInterface;

class BPMSWorkflowStoreFormAPITest extends APITestBase implements APITestInterface
{
    use WithFaker;
    use WorkflowProvider;

    /**
     * @test
     */
    public function store_user_request_via_workflow_form(): void
    {
        // Arrange
        setting()->set(['crm_has_email_field' => false]);
        $taskCount = Task::query()->count();
        $lmsProduct = Product::factory()->create();
        $clientVariablesCount = 2;
        $workflow = $this->workflowProvider($clientVariablesCount);
        $userRequestData = [
            'full_name' => $this->faker->name,
            'mobile' => $this->faker('fa_IR')->mobileNumber,
            'entity_type' => $lmsProduct->getMorphClass(),
            'entity_id' => $lmsProduct->id,
        ];

        // Act
        $response = $this->actingAsGuess()
            ->postJson($this->getRoute($workflow->name_en), $userRequestData);

        // Assert
        $response->assertOk();
        $this->assertEquals(
            trans('bpms::success-messages.consultation_request_successfully_registered'),
            $response->json('message'),
        );
        $this->assertEquals($taskCount + 1, Task::query()->count());
    }

    private function getRoute(string $workflowNameEn): string
    {
        return route(
            'api.workflow.form.store',
            [
                'workflow' => $workflowNameEn,
            ]
        );
    }
}
