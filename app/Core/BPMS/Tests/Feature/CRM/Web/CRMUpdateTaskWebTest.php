<?php

namespace App\Core\BPMS\Tests\Feature\CRM\Web;

use App\Core\BPMS\Entities\FailureReason;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Services\FollowupNoticeSender;
use App\Core\BPMS\Tests\WorkflowProvider;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Enums\NotificationType;
use App\Core\User\Entities\User;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Mail;
use Tests\WebTestBase;

class CRMUpdateTaskWebTest extends WebTestBase
{
    use WorkflowProvider;
    use WithFaker;

    public function test_update_task_by_owner(): void
    {
        // Arrange
        $owner = $this->createOwner('crm_manager');
        $workflow = $this->provideWorkflow(
            stateCount  : 1,
            taskCount   : 1,
            workflowData: ['type' => WorkflowType::CARE],
            taskData    : ['owner_id' => $owner->id],
            stateData   : fn() => [
                'position' => Arr::random([StatePosition::Start, StatePosition::Middle]),
            ],
        );
        $task = $workflow->tasks->first();

        // Act
        $newName = $this->faker->name();
        $data = $task->toArray();
        $data['owner'] = $data['owner_id'];
        $data['state'] = $data['state_id'];
        $data['next_followup_date'] = $data['next_followup_date'];
        $data['pinned'] = null;
        $response = $this->actingAsClient($owner)
            ->post(
                $this->getRoute($task),
                array_merge(
                    $data,
                    [
                        'full_name' => $newName,
                    ]
                )
            );

        // Asserts
        $response->assertOk();
        $this->assertDatabaseHas(
            $task->getTable(),
            [
                'id' => $task->id,
                'full_name' => $newName,
            ]
        );
    }

    public function test_task_cannot_be_updated_by_non_owner(): void
    {
        // Arrange
        $owner = $this->createOwner('crm_manager');
        $actor = $this->createOwner('crm_manager');
        $workflow = $this->provideWorkflow(
            stateCount  : 1,
            taskCount   : 1,
            workflowData: ['type' => WorkflowType::CARE],
            taskData    : ['owner_id' => $owner->id],
            stateData   : fn() => [
                'position' => Arr::random([StatePosition::Start, StatePosition::Middle]),
            ],
        );
        $task = $workflow->tasks->first();

        // Act
        $response = $this->actingAsClient($actor)
            ->post(
                $this->getRoute($task),
                array_merge(
                    $task->toArray(),
                    ['full_name' => $this->faker->name()]
                )
            );

        // Asserts
        $response->assertForbidden();
        $this->assertEquals(
            trans('bpms::error-messages.cannot_manage_task'),
            $response->json('message'),
        );
    }

    private function getRoute(Task $task): string
    {
        return route(
            'bpms.workflow.task.update',
            [
                'workflow' => $task->workflow_id,
                'task' => $task->id
            ]
        );
    }
}
