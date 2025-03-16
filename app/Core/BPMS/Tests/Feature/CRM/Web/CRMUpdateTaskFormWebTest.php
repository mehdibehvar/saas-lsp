<?php

namespace App\Core\BPMS\Tests\Feature\CRM\Web;

use App\Core\BPMS\Entities\Source;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Tests\WorkflowProvider;
use App\Core\User\Entities\User;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\WebTestBase;

class CRMUpdateTaskFormWebTest extends WebTestBase
{
    use WorkflowProvider;
    use WithFaker;

    public function test_update_task_form(): void
    {
        // Arrange
        $owner = $this->createOwner('crm_manager');
        $sources = Source::query()
            ->where('is_manually', '=', true)
            ->get();
        $selectedUser = User::factory()->create();
        $workflow = $this->provideWorkflow(
            stateCount  : 2,
            workflowData: ['type' => WorkflowType::CARE],
        );

        // Act
        $response = $this->actingAsClient($owner)
            ->post($this->getRoute($workflow, $selectedUser));

        // Asserts
        $response->assertOk();
        $html = $response->json('data.html');
        self::assertNotEmpty($html);
        foreach ($sources as $source) {
            self::assertTrue(str_contains($html, $source->title));
        }
        foreach (TaskPriority::cases() as $priority) {
            self::assertTrue(str_contains($html, $priority->value));
        }
        self::assertTrue(str_contains($html, $selectedUser->mobile));
        self::assertTrue(str_contains($html, $workflow->id));

    }

    private function getRoute(Workflow $workflow, User $selectedUser): string
    {
        return route(
            'bpms.workflow.task.updateForm',
            [
                'workflow' => $workflow->id,
                'user' => $selectedUser->id,
            ]
        );
    }
}
