<?php

namespace App\Core\BPMS\Tests\Feature\CRM\Web;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\WorkflowType;
use Tests\WebTestBase;

class BPMSCRMToScreenWebTest extends WebTestBase
{
    /**
     * @test
     */
    public function redirect_to_crm_page_successfully(): void
    {
        // Arrange
        $type = WorkflowType::Sale;
        $menu = 'crm';
        $defaultWorkflow = $this->workflowProvider($type, true);
        $this->workflowProvider($type);
        $this->workflowProvider(WorkflowType::Task, true);

        // Act
        $response = $this->actingAsAdmin()
            ->get($this->getRoute($type, $menu))
        ;

        // Assert
        $response->assertStatus(302);
        $response->assertRedirect($this->getRedirectedRoute($defaultWorkflow, $menu));
    }

    private function workflowProvider(
        WorkflowType $type,
        bool         $isDefault = false
    ): Workflow {
        return Workflow::factory()
            ->state(
                [
                    'type' => $type,
                    'is_default' => $isDefault,
                ]
            )
            ->forCreator()
            ->create()
        ;
    }

    private function getRoute(
        WorkflowType $type,
        string       $menu
    ): string {
        return route(
            'bpms.workflow.toScreen',
            [
                'type' => $type->value,
                'menu' => $menu,
            ]
        );
    }

    private function getRedirectedRoute(
        Workflow $workflow,
        string   $menu
    ): string {
        return route(
            'bpms.workflow.screen',
            [
                'workflow' => $workflow->id,
                'menu' => $menu,
            ]
        );
    }
}
