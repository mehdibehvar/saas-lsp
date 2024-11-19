<?php

namespace App\Core\BPMS\Tests\Feature\Workflow\V1;

use App\Core\BPMS\Tests\WorkflowTestBase;
use Tests\APITestInterface;

class BPMSWorkflowPrepareFormAPITest extends WorkflowTestBase implements APITestInterface
{
    /**
     * @test
     */
    public function prepare_workflow_form_data(): void
    {
        // Arrange
        $clientVariablesCount = 4;
        $workflow = $this->workflowProvider($clientVariablesCount);

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute($workflow->name_en))
        ;

        // Assert
        $data = $response->json('data');
        $response->assertStatus(200);
        $this->assertEquals(
            ['id', 'name_en', 'name_fa', 'welcome_message', 'variables'],
            array_keys($data)
        );
        $this->assertEquals($workflow->id, $data['id']);
        $this->assertEquals($workflow->name_en, $data['name_en']);
        $this->assertEquals($clientVariablesCount, count($data['variables']));
    }

    private function getRoute(string $workflowNameEn): string
    {
        return route(
            'api.workflow.form',
            [
                'workflow' => $workflowNameEn,
            ]
        );
    }
}
