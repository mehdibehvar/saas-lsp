<?php

namespace App\Core\BPMS\Tests\Feature\CRM\Web;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Tests\WorkflowProvider;
use Tests\WebTestBase;

class CRMGloballySearchWebTest extends WebTestBase
{
    use WorkflowProvider;

    public static function searchParamsProvider(): array
    {
        return [
            'search_id' => [
                'type' => WorkflowType::Crm,
                'column' => 'id',
                'searchKey' => '1123123',
            ],
            'search_user_id' => [
                'type' => WorkflowType::Task,
                'column' => 'user_id',
                'searchKey' => '5123123',
            ],
            'search_email' => [
                'type' => WorkflowType::Crm,
                'column' => 'email',
                'searchKey' => 'test@gmail.com',
            ],
            'search_mobile' => [
                'type' => WorkflowType::Request,
                'column' => 'mobile',
                'searchKey' => '0987654321',
            ],
            'search_name' => [
                'type' => WorkflowType::Sale,
                'column' => 'full_name',
                'searchKey' => 'تستر',
            ],
        ];
    }

    /**
     * @dataProvider searchParamsProvider
     */
    public function test_globally_search_with_different_param(
        WorkflowType $workflowType,
        string       $column,
        string       $searchKey,
    ): void {
        // Arrange
        $workflow = $this->provideWorkflow(
            stateCount: 1,
            taskCount: 3,
            workflowData: ['type' => $workflowType]
        );
        $task = $this->createTask($workflow, $column, $searchKey);

        // Act
        $response = $this->actingAsAdmin()
            ->post(
                $this->getRoute(),
                ['type' => $workflowType->value, 's' => $searchKey]
            );

        // Asserts
        $response->assertOk();
        $html = $response->json('data.html');
        $this->assertNotEmpty($html);
        $this->assertTrue(
            str_contains($html, $task->id),
        );
    }

    private function getRoute(): string
    {
        return route('bpms.workflow.globallySearch');
    }

    private function createTask(Workflow $workflow, string $column, string $searchKey): Task
    {
        if ($column === 'user_id') {
            return Task::factory()
                ->state(['workflow_id' => $workflow->id])
                ->forUser(['id' => $searchKey])
                ->create();
        }

        return Task::factory()
            ->state(
                [
                    'workflow_id' => $workflow->id,
                    $column => $searchKey,
                ]
            )
            ->create();
    }
}
