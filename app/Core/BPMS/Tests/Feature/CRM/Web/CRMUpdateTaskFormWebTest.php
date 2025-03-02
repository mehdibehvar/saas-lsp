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

class CRMUpdateTaskFormWebTest extends WebTestBase
{
    use WorkflowProvider;
    use WithFaker;

    public function test_update_task_form(): void
    {
        // Arrange
        $owner = $this->createOwner('crm_manager');
        $workflow = $this->provideWorkflow(
            stateCount  : 1,
            taskCount   : 1,
            workflowData: ['type' => WorkflowType::Crm],
            taskData    : ['owner_id' => $owner->id],
            stateData   : fn() => [
                'position' => Arr::random([StatePosition::Start, StatePosition::Middle]),
            ],
        );
        $task = $workflow->tasks->first();

        // Act
        $response = $this->actingAsClient($owner)
            ->post(
                $this->getRoute($task)
            );

        // Asserts
        $response->assertOk();

    }

    private function getRoute(Workflow $workflow): string
    {
        return route(
            'bpms.workflow.task.updateForm',
            [
                'workflow' => $workflow->id,
            ]
        );
    }
}
