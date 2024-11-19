<?php

namespace App\Core\BPMS\Tests\Feature\Workflow\V1;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Tests\WorkflowTestBase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\APITestInterface;

class BPMSWorkflowStoreFormAPITest extends WorkflowTestBase implements APITestInterface
{
    use WithFaker;

    /**
     * @test
     */
    public function store_user_request_via_workflow_form(): void
    {
        // Arrange
        setting()->set(['crm_has_email_field' => false]);
        $taskCount = Task::query()->count();
        $clientVariablesCount = 2;
        $workflow = $this->workflowProvider($clientVariablesCount);
        $userRequestData = [
            'full_name' => $this->faker->name,
            'mobile' => $this->faker('fa_IR')->mobileNumber,
        ];

        // Act
        $response = $this->actingAsGuess()
            ->postJson($this->getRoute($workflow->name_en), $userRequestData)
        ;

        // Assert
        $response->assertStatus(200);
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
